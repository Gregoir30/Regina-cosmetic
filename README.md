# Regina-cosmetic
An e-commerce website for the sale of cosmetic products, skincare essentials, and beauty accessories.

## Base de données

Le schéma est géré par des migrations SQL versionnées dans `database/migrations/` :

| Fichier | Contenu |
|---|---|
| `001_create_schema.sql` | Tables (InnoDB, utf8mb4), clés étrangères, contraintes d'unicité |
| `002_seed_catalogue.sql` | Rôles, catégories et catalogue de produits |

### Créer / mettre à jour la base

Avec MySQL démarré (WAMP), depuis la racine du projet :

```bash
php database/migrate.php            # crée la base si besoin et applique les migrations en attente
php database/migrate.php --status   # affiche l'état des migrations
```

La connexion utilise `config/config.php` (par défaut `root` sans mot de passe sur la
base `base2`) ; surcharger avec les variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
ou un fichier `config/config.local.php`.

Pour faire évoluer le schéma, **ajouter** un nouveau fichier numéroté
(ex. `003_ajout_colonne_x.sql`) : une migration déjà appliquée n'est jamais rejouée
et ne doit pas être modifiée.

### Créer un administrateur

Aucun compte n'est fourni. Générer un hash de mot de passe :

```bash
php -r "echo password_hash('VOTRE_MOT_DE_PASSE', PASSWORD_DEFAULT), PHP_EOL;"
```

puis, avec le hash obtenu :

```sql
INSERT INTO administrateurs (nom, prenom, email, mot_de_passe)
VALUES ('Admin', 'Regina', 'admin@example.com', '<hash>');
```
