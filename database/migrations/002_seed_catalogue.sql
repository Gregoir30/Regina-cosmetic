-- =============================================================================
-- Migration 002 : données de référence (rôles, catégories, catalogue)
-- Aucun compte n'est créé ici : voir README pour créer un administrateur.
-- =============================================================================

INSERT INTO roles (id, nom) VALUES
    (1, 'utilisateur'),
    (2, 'administrateur');

INSERT INTO categories (id, nom) VALUES
    (1, 'Soins du Visage'),
    (2, 'Produits Capillaires'),
    (3, 'Maquillage'),
    (4, 'Parfums'),
    (5, 'Soins du Corps'),
    (6, 'Soins des Ongles');

INSERT INTO produits (nom, description, prix, categorie_id, image_url, stock) VALUES
    ('Palette de fards à paupières', 'Palette de 12 couleurs pour les yeux', 22.99, 3, 'url_image_palette_fards.jpg', 20),
    ('Huile capillaire nourrissante à l\'argan', 'Huile pour nourrir et hydrater les cheveux', 18.99, 1, 'url_image_huile_argan.jpg', 35),
    ('Fond de teint liquide SPF 20', 'Fond de teint longue tenue avec protection solaire', 27.99, 3, 'url_image_fond_teint_spf20.jpg', 30),
    ('Parfum floral pour femmes', 'Parfum léger et floral pour femmes', 39.99, 4, 'url_image_parfum_floral.jpg', 15),
    ('Parfum fruité pour enfants', 'Parfum doux et fruité pour enfants', 29.99, 4, 'url_image_parfum_enfants.jpg', 10),
    ('Gel douche hydratant à la noix de coco', 'Gel douche nourrissant et parfumé', 9.99, 5, 'url_image_gel_douche_noix_coco.jpg', 50),
    ('Lotion pour le corps à l\'huile d\'amande douce', 'Lotion hydratante et apaisante pour le corps', 14.99, 5, 'url_image_lotion_corps_huile_amande.jpg', 30),
    ('Gommage corporel exfoliant au sucre', 'Gommage doux pour une peau lisse et éclatante', 12.99, 5, 'url_image_gommage_corporel.jpg', 35),
    ('Crème hydratante visage', 'Crème hydratante pour tous types de peau', 15.99, 1, 'url_image_creme_hydratante.jpg', 25),
    ('Kit de soins des cuticules', 'Kit complet pour des cuticules soignées', 10.99, 6, 'url_image_kit_cuticules.jpg', 40),
    ('Lime à ongles professionnelle', 'Lime à ongles pour une manucure parfaite', 4.99, 6, 'url_image_lime_ongles.jpg', 80),
    ('Masque', 'soins de visage', 15.25, 1, 'image.gpg', 0),
    ('Shampoing revitalisant', 'Shampoing pour cheveux abîmés', 13.49, 2, 'url_image_shampoing_revitalisant.jpg', 40),
    ('Déodorant naturel', 'Déodorant sans aluminium', 9.99, 5, 'url_image_deodorant_naturel.jpg', 30),
    ('Vernis à ongles rouge vif', 'Vernis à ongles avec finition brillante', 7.49, 6, 'url_image_vernis_rouge.jpg', 50),
    ('Crème solaire SPF 50', 'Crème solaire haute protection', 19.99, 1, 'url_image_creme_solaire.jpg', 15),
    ('Sérum réparateur cheveux', 'Sérum pour cheveux abîmés', 14.99, 2, 'url_image_serum_cheveux.jpg', 35),
    ('Blush rose', 'Blush poudre pour les joues', 12.49, 3, 'url_image_blush_rose.jpg', 25),
    ('Gel hydratant corps', 'Gel hydratant pour peau sèche', 11.99, 5, 'url_image_gel_corps.jpg', 40),
    ('Huile pour ongles', 'Huile nourrissante pour ongles', 8.99, 6, 'url_image_huile_ongles.jpg', 45),
    ('Eau micellaire', 'Eau micellaire pour démaquillage', 10.99, 1, 'url_image_eau_micellaire.jpg', 50),
    ('Après-shampoing démêlant', 'Après-shampoing pour cheveux lisses', 12.49, 2, 'url_image_apres_shampoing.jpg', 30),
    ('Crayon à lèvres nude', 'Crayon à lèvres longue tenue', 6.99, 3, 'url_image_crayon_levres.jpg', 60),
    ('Savon exfoliant', 'Savon avec micro-billes exfoliantes', 7.99, 5, 'url_image_savon_exfoliant.jpg', 50),
    ('Lime à ongles en verre', 'Lime à ongles durable en verre', 5.99, 6, 'url_image_lime_verre.jpg', 70),
    ('Masque hydratant', 'Masque hydratant pour le visage', 14.99, 1, 'url_image_masque_hydratant.jpg', 20),
    ('Spray volumateur cheveux', 'Spray pour volume des cheveux', 13.99, 2, 'url_image_spray_volumateur.jpg', 25),
    ('Eyeliner liquide', 'Eyeliner noir intense', 11.49, 3, 'url_image_eyeliner.jpg', 40),
    ('Lotion tonique', 'Lotion tonique rafraîchissante', 9.49, 5, 'url_image_lotion_tonique.jpg', 30),
    ('Base de vernis', 'Base de vernis pour protection des ongles', 7.49, 6, 'url_image_base_vernis.jpg', 55);
