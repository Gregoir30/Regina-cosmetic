<?php
/**
 * Migration 003 : reprise des données de l'ancienne base du site (base2).
 *
 * L'ancienne base (tables MyISAM, sans clés étrangères) est lue sans être modifiée,
 * sur le même serveur MySQL. Son nom : variable IMPORT_SOURCE_DB, « base2 » par défaut.
 *
 *   DB_NAME=regina IMPORT_SOURCE_DB=base2 php database/migrate.php
 *
 * - Pas de base source : rien n'est importé et la migration est marquée appliquée
 *   (nouvelle installation).
 * - La base cible ne doit encore contenir aucun compte ni commande : sinon la migration
 *   s'arrête sans rien modifier.
 * - Tout est importé dans une transaction : en cas d'erreur, rien n'est conservé.
 *
 * Nettoyage effectué pendant la reprise :
 * - identifiants conservés (les liens entre tables restent valables) ;
 * - mots de passe stockés en clair hachés avec password_hash() (les comptes restent
 *   utilisables, mais ces mots de passe doivent être considérés comme compromis) ;
 * - emails en double fusionnés : le compte le plus ancien est gardé, les commandes et
 *   posts des doublons lui sont rattachés ;
 * - références vers des lignes inexistantes mises à NULL, ou ligne ignorée si elle n'a
 *   plus de sens (détail de commande sans commande, post sans destinataire) ;
 * - montant_total des commandes calculé à partir des lignes de commande.
 */

return function (PDO $pdo, array $db): string {
    $source = getenv('IMPORT_SOURCE_DB') ?: 'base2';
    if (!preg_match('/^[A-Za-z0-9_]+$/', $source)) {
        throw new RuntimeException("Nom de base source invalide : $source");
    }
    if ($source === $db['name']) {
        throw new RuntimeException("La base source et la base cible sont identiques (`$source`) : choisissez un autre DB_NAME.");
    }

    $existe = $pdo->query('SELECT 1 FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ' . $pdo->quote($source))->fetchColumn();
    if (!$existe) {
        return "Aucune base `$source` sur ce serveur : rien à importer.";
    }
    $tablesSource = $pdo->query('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = ' . $pdo->quote($source))
        ->fetchAll(PDO::FETCH_COLUMN);

    // Refuse d'importer dans une base déjà utilisée
    foreach (['utilisateurs', 'administrateurs', 'commandes', 'messages', 'poste', 'avis_clients'] as $t) {
        if ((int) $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn() > 0) {
            throw new RuntimeException("La table `$t` de la base cible contient déjà des données : "
                . "l'import se fait uniquement dans une base neuve (rien n'a été modifié).");
        }
    }

    /** Lignes d'une table de la source (tableau vide si la table n'existe pas). */
    $lire = function (string $table, string $ordre = 'id') use ($pdo, $source, $tablesSource): array {
        return in_array($table, $tablesSource, true)
            ? $pdo->query("SELECT * FROM `$source`.`$table` ORDER BY $ordre")->fetchAll(PDO::FETCH_ASSOC)
            : [];
    };
    $texte = fn ($v, int $max) => mb_substr(trim((string) $v), 0, $max);
    $date = fn ($v) => $v && !str_starts_with((string) $v, '0000') ? $v : date('Y-m-d H:i:s');
    $id = fn ($v) => (int) $v > 0 ? (int) $v : null;

    $stats = [];
    $alertes = [];

    $pdo->beginTransaction();
    try {
        // ---- Catalogue : remplace le catalogue d'exemple (002) par celui de la source
        $categories = $lire('categories');
        $produits = $lire('produits');
        $catMap = [];
        if ($produits || $categories) {
            $pdo->exec('DELETE FROM produits');
            $pdo->exec('DELETE FROM categories');

            $parNom = [];
            $ins = $pdo->prepare('INSERT INTO categories (id, nom) VALUES (?, ?)');
            foreach ($categories as $c) {
                $nom = $texte($c['nom'], 100);
                if (!$id($c['id']) || $nom === '') {
                    continue;
                }
                $cle = mb_strtolower($nom);
                if (isset($parNom[$cle])) { // même nom : fusion
                    $catMap[(int) $c['id']] = $parNom[$cle];
                    continue;
                }
                $ins->execute([(int) $c['id'], $nom]);
                $catMap[(int) $c['id']] = $parNom[$cle] = (int) $c['id'];
            }
            $stats['categories'] = count(array_unique($catMap));

            $ins = $pdo->prepare('INSERT INTO produits (id, nom, description, prix, categorie_id, image_url, stock) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $n = 0;
            foreach ($produits as $p) {
                $nom = $texte($p['nom'], 255);
                if (!$id($p['id']) || $nom === '') {
                    continue;
                }
                $ins->execute([
                    (int) $p['id'], $nom, $p['description'], max(0, round((float) $p['prix'], 2)),
                    $catMap[(int) $p['categorie_id']] ?? null,
                    trim((string) $p['image_url']) ?: null, max(0, (int) $p['stock']),
                ]);
                $n++;
            }
            $stats['produits'] = $n;
        }
        $produitsCibles = array_flip($pdo->query('SELECT id FROM produits')->fetchAll(PDO::FETCH_COLUMN));
        $prixProduits = $pdo->query('SELECT id, prix FROM produits')->fetchAll(PDO::FETCH_KEY_PAIR);

        // ---- Comptes (clients puis administrateurs)
        $enClair = 0;
        $importerComptes = function (string $table, int $roleId) use ($lire, $pdo, $texte, $date, $id, &$enClair): array {
            $map = [];      // ancien id => id conservé
            $parEmail = [];
            $doublons = 0;
            $ins = $pdo->prepare("INSERT INTO `$table` (id, nom, prenom, email, mot_de_passe, date_inscription, role_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            foreach ($lire($table) as $u) {
                $email = $texte($u['email'], 255);
                if (!$id($u['id']) || $email === '') {
                    continue;
                }
                $cle = mb_strtolower($email);
                if (isset($parEmail[$cle])) {
                    $map[(int) $u['id']] = $parEmail[$cle];
                    $doublons++;
                    continue;
                }
                $mdp = (string) $u['mot_de_passe'];
                if ($mdp === '') {
                    // Pas de mot de passe : compte inutilisable tant qu'il n'est pas réinitialisé
                    $mdp = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
                } elseif (password_get_info($mdp)['algo'] === null) {
                    $mdp = password_hash($mdp, PASSWORD_DEFAULT);
                    $enClair++;
                }
                $ins->execute([(int) $u['id'], $texte($u['nom'], 100), $texte($u['prenom'], 100), $email, $mdp, $date($u['date_inscription']), $roleId]);
                $map[(int) $u['id']] = $parEmail[$cle] = (int) $u['id'];
            }
            return [$map, $doublons];
        };
        [$userMap, $doublonsU] = $importerComptes('utilisateurs', 1);
        [$adminMap, $doublonsA] = $importerComptes('administrateurs', 2);
        $stats['clients'] = count(array_unique($userMap));
        $stats['administrateurs'] = count(array_unique($adminMap));
        if ($doublonsU + $doublonsA) {
            $alertes[] = ($doublonsU + $doublonsA) . ' compte(s) en double (même email) fusionné(s) avec le compte le plus ancien.';
        }
        if ($enClair) {
            $alertes[] = "$enClair mot(s) de passe stocké(s) en clair ont été hachés : demandez à ces comptes de changer de mot de passe.";
        }
        $communs = array_intersect(
            $pdo->query('SELECT LOWER(email) FROM utilisateurs')->fetchAll(PDO::FETCH_COLUMN),
            $pdo->query('SELECT LOWER(email) FROM administrateurs')->fetchAll(PDO::FETCH_COLUMN)
        );
        if ($communs) {
            $alertes[] = count($communs) . ' email(s) présent(s) à la fois chez les clients et les administrateurs : '
                . 'à la connexion, le compte client est essayé en premier.';
        }

        // ---- Commandes et lignes de commande
        $statuts = ['en attente', 'traitee', 'expediee', 'livree', 'annulee'];
        $ins = $pdo->prepare('INSERT INTO commandes (id, utilisateur_id, montant_total, statut, date_commande) VALUES (?, ?, 0, ?, ?)');
        $commandes = [];
        foreach ($lire('commandes') as $c) {
            if (!$id($c['id'])) {
                continue;
            }
            $statut = in_array($c['statut'], $statuts, true) ? $c['statut'] : 'en attente';
            $ins->execute([(int) $c['id'], $userMap[(int) $c['utilisateur_id']] ?? null, $statut, $date($c['date_commande'])]);
            $commandes[(int) $c['id']] = true;
        }
        $stats['commandes'] = count($commandes);

        $ins = $pdo->prepare('INSERT INTO details_commande (id, commande_id, produit_id, quantite, prix_unitaire, sous_total) VALUES (?, ?, ?, ?, ?, ?)');
        $n = $ignores = 0;
        foreach ($lire('details_commande') as $d) {
            $quantite = (int) $d['quantite'];
            if (!$id($d['id']) || !isset($commandes[(int) $d['commande_id']]) || $quantite <= 0) {
                $ignores++;
                continue;
            }
            $produitId = isset($produitsCibles[(int) $d['produit_id']]) ? (int) $d['produit_id'] : null;
            // Prix payé : celui de la ligne, sinon déduit du sous-total, sinon prix actuel du produit
            $prix = $d['prix_unitaire'] !== null ? (float) $d['prix_unitaire']
                : ($d['sous_total'] !== null ? (float) $d['sous_total'] / $quantite : (float) ($prixProduits[$produitId] ?? 0));
            $prix = max(0, round($prix, 2));
            $ins->execute([(int) $d['id'], (int) $d['commande_id'], $produitId, $quantite, $prix, round($prix * $quantite, 2)]);
            $n++;
        }
        $stats['lignes de commande'] = $n;
        if ($ignores) {
            $alertes[] = "$ignores ligne(s) de commande ignorée(s) (commande inexistante ou quantité nulle).";
        }
        $pdo->exec('UPDATE commandes c SET montant_total = (SELECT COALESCE(SUM(d.sous_total), 0) FROM details_commande d WHERE d.commande_id = c.id)');

        // ---- Avis clients (un avis par client et par produit, note de 1 à 5)
        $ins = $pdo->prepare('INSERT INTO avis_clients (id, produit_id, utilisateur_id, note, commentaire, date_avis) VALUES (?, ?, ?, ?, ?, ?)');
        $vus = [];
        foreach ($lire('avis_clients') as $a) {
            $u = $userMap[(int) $a['utilisateur_id']] ?? null;
            $p = (int) $a['produit_id'];
            $note = (int) $a['note'];
            if (!$id($a['id']) || !$u || !isset($produitsCibles[$p]) || $note < 1 || $note > 5 || isset($vus["$p-$u"])) {
                continue;
            }
            $ins->execute([(int) $a['id'], $p, $u, $note, $a['commentaire'], $date($a['date_avis'])]);
            $vus["$p-$u"] = true;
        }
        $stats['avis'] = count($vus);

        // ---- Messages de contact
        $ins = $pdo->prepare('INSERT INTO messages (id, name, email, message, date_created) VALUES (?, ?, ?, ?, ?)');
        $n = 0;
        foreach ($lire('messages') as $m) {
            if (!$id($m['id'])) {
                continue;
            }
            $ins->execute([(int) $m['id'], $texte($m['name'], 255), $texte($m['email'], 255), (string) $m['message'], $date($m['date_created'])]);
            $n++;
        }
        $stats['messages'] = $n;

        // ---- Posts (un post sans destinataire existant n'est plus visible : ignoré)
        $ins = $pdo->prepare('INSERT INTO poste (id, titre, contenu, id_utilisateur, id_administrateur, date_poste) VALUES (?, ?, ?, ?, ?, ?)');
        $n = $ignores = 0;
        foreach ($lire('poste') as $p) {
            $u = $userMap[(int) $p['id_utilisateur']] ?? null;
            if (!$id($p['id']) || !$u) {
                $ignores++;
                continue;
            }
            $ins->execute([(int) $p['id'], $texte($p['titre'], 255), (string) $p['contenu'], $u,
                $adminMap[(int) $p['id_administrateur']] ?? null, $date($p['date_poste'])]);
            $n++;
        }
        $stats['posts'] = $n;
        if ($ignores) {
            $alertes[] = "$ignores post(s) ignoré(s) (destinataire inexistant).";
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    $lignes = ["Import depuis `$source` :"];
    foreach ($stats as $quoi => $n) {
        $lignes[] = sprintf('  %-20s %d', $quoi, $n);
    }
    foreach ($alertes as $a) {
        $lignes[] = "Attention : $a";
    }
    $lignes[] = "La base `$source` n'a pas été modifiée ; supprimez-la quand l'import est validé.";
    return implode("\n", $lignes);
};
