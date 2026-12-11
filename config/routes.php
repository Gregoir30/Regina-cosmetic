<?php
/**
 * Table des routes : nom => [méthodes HTTP, chemin, script].
 *
 * - Le nom sert à générer les liens : route('produit', ['id' => 5]) donne /produit/5.
 * - Le chemin peut contenir des paramètres {id} (nombres entiers), transmis au script
 *   dans $_GET. Les autres paramètres passés à route() vont dans la chaîne de requête.
 * - Le script (dans app/pages/) est relatif à la racine du projet ; il n'est pas
 *   accessible depuis le navigateur, seul public/ l'est.
 * - Un même chemin peut avoir une route GET (afficher) et une route POST (traiter).
 *
 * Pour ajouter une page : créer le script, ajouter sa ligne ici, puis faire ses liens
 * avec route('nom').
 */

return [
    // ---- Boutique
    'accueil'         => ['GET',  '/',                 'app/pages/boutique/accueil.php'],
    'catalogue'       => ['GET',  '/catalogue',        'app/pages/boutique/catalogue.php'],   // ?categorie=
    'produit'         => ['GET',  '/produit/{id}',     'app/pages/boutique/produit.php'],
    'recherche'       => ['GET',  '/recherche',        'app/pages/boutique/recherche.php'],   // ?q=
    'panier'          => ['GET',  '/panier',           'app/pages/boutique/panier.php'],
    'panier.action'   => ['POST', '/panier',           'app/pages/boutique/panier_action.php'],
    'commande'        => ['POST', '/commande',         'app/pages/boutique/commande.php'],
    'contact'         => ['GET',  '/contact',          'app/pages/boutique/contact.php'],
    'contact.envoyer' => ['POST', '/contact',          'app/pages/boutique/contact_envoyer.php'],

    // ---- Compte
    'connexion'           => ['GET|POST', '/connexion',           'app/pages/compte/connexion.php'],      // ?retour=
    'inscription'         => ['GET|POST', '/inscription',         'app/pages/compte/inscription.php'],   // ?retour=
    'deconnexion'         => ['GET',      '/deconnexion',         'app/pages/compte/deconnexion.php'],
    'compte'              => ['GET',      '/compte',              'app/pages/compte/compte.php'],    // ?commande=
    'compte.mot_de_passe' => ['GET|POST', '/compte/mot-de-passe', 'app/pages/compte/mot_de_passe.php'],

    // ---- Administration
    'admin'                    => ['GET',      '/admin',                        'app/pages/admin/tableau_de_bord.php'],
    'admin.produits'           => ['GET',      '/admin/produits',               'app/pages/admin/produits.php'],      // ?q=
    'admin.produits.nouveau'   => ['GET|POST', '/admin/produits/nouveau',       'app/pages/admin/produit_formulaire.php'],
    'admin.produits.modifier'  => ['GET|POST', '/admin/produits/{id}/modifier', 'app/pages/admin/produit_formulaire.php'],
    'admin.produits.supprimer' => ['POST',     '/admin/produits/supprimer',     'app/pages/admin/produit_supprimer.php'],
    'admin.commandes'          => ['GET|POST', '/admin/commandes',              'app/pages/admin/commandes.php'],    // ?statut=
    'admin.clients'            => ['GET',      '/admin/clients',                'app/pages/admin/clients.php'],             // ?q=
    'admin.clients.voir'       => ['GET',      '/admin/clients/{id}',           'app/pages/admin/client.php'],
    'admin.clients.modifier'   => ['GET|POST', '/admin/clients/{id}/modifier',  'app/pages/admin/client_formulaire.php'],
    'admin.clients.supprimer'  => ['POST',     '/admin/clients/supprimer',      'app/pages/admin/client_supprimer.php'],
    'admin.posts'              => ['GET',      '/admin/posts',                  'app/pages/admin/posts.php'],
    'admin.posts.envoyer'      => ['POST',     '/admin/posts',                  'app/pages/admin/post_envoyer.php'],
    'admin.posts.supprimer'    => ['POST',     '/admin/posts/supprimer',        'app/pages/admin/post_supprimer.php'],
    'admin.messages'           => ['GET|POST', '/admin/messages',               'app/pages/admin/messages.php'],
];
