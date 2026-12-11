<?php
/**
 * Table des routes : nom => [méthodes HTTP, chemin, script].
 *
 * - Le nom sert à générer les liens : route('produit', ['id' => 5]) donne /produit/5.
 * - Le chemin peut contenir des paramètres {id} (nombres entiers), transmis au script
 *   dans $_GET. Les autres paramètres passés à route() vont dans la chaîne de requête.
 * - Le script est relatif à la racine du projet ; il n'est jamais appelé directement.
 * - Un même chemin peut avoir une route GET (afficher) et une route POST (traiter).
 *
 * Pour ajouter une page : créer le script, ajouter sa ligne ici, puis faire ses liens
 * avec route('nom').
 */

return [
    // ---- Boutique
    'accueil'         => ['GET',  '/',                 'site/frontend/index.php'],
    'catalogue'       => ['GET',  '/catalogue',        'site/frontend/section2.php'],   // ?categorie=
    'produit'         => ['GET',  '/produit/{id}',     'site/backend/view_product.php'],
    'recherche'       => ['GET',  '/recherche',        'site/frontend/section4.php'],   // ?q=
    'panier'          => ['GET',  '/panier',           'site/frontend/section3.php'],
    'panier.action'   => ['POST', '/panier',           'site/backend/panier.php'],
    'commande'        => ['POST', '/commande',         'site/backend/commande.php'],
    'contact'         => ['GET',  '/contact',          'site/frontend/section5.php'],
    'contact.envoyer' => ['POST', '/contact',          'site/backend/messages.php'],

    // ---- Compte
    'connexion'           => ['GET|POST', '/connexion',           'loginpage/login.php'],      // ?retour=
    'inscription'         => ['GET|POST', '/inscription',         'loginpage/register.php'],   // ?retour=
    'deconnexion'         => ['GET',      '/deconnexion',         'loginpage/logout.php'],
    'compte'              => ['GET',      '/compte',              'loginpage/mycount.php'],    // ?commande=
    'compte.mot_de_passe' => ['GET|POST', '/compte/mot-de-passe', 'loginpage/mot_de_passe.php'],

    // ---- Administration
    'admin'                    => ['GET',      '/admin',                        'site/frontend/admin.php'],
    'admin.produits'           => ['GET',      '/admin/produits',               'site/backend/products.php'],      // ?q=
    'admin.produits.nouveau'   => ['GET|POST', '/admin/produits/nouveau',       'site/backend/edit_admin_product.php'],
    'admin.produits.modifier'  => ['GET|POST', '/admin/produits/{id}/modifier', 'site/backend/edit_admin_product.php'],
    'admin.produits.supprimer' => ['POST',     '/admin/produits/supprimer',     'site/backend/delete_admin_product.php'],
    'admin.commandes'          => ['GET|POST', '/admin/commandes',              'site/backend/v_commande.php'],    // ?statut=
    'admin.clients'            => ['GET',      '/admin/clients',                'loginpage/view.php'],             // ?q=
    'admin.clients.voir'       => ['GET',      '/admin/clients/{id}',           'loginpage/u_view.php'],
    'admin.clients.modifier'   => ['GET|POST', '/admin/clients/{id}/modifier',  'loginpage/edit.php'],
    'admin.clients.supprimer'  => ['POST',     '/admin/clients/supprimer',      'loginpage/delete.php'],
    'admin.posts'              => ['GET',      '/admin/posts',                  'site/frontend/post.php'],
    'admin.posts.envoyer'      => ['POST',     '/admin/posts',                  'site/backend/envoyer_poste.php'],
    'admin.posts.supprimer'    => ['POST',     '/admin/posts/supprimer',        'site/frontend/delete_post.php'],
    'admin.messages'           => ['GET|POST', '/admin/messages',               'site/backend/v_messages.php'],
];
