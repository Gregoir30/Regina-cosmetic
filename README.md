# Regina-cosmetic
An e-commerce website for the sale of cosmetic products, skincare essentials, and beauty accessories.

## Base de données

Importer `base2.sql` dans MySQL (base `base2`). Le dump ne contient que le catalogue
(catégories, produits, rôles) : aucun compte n'est fourni.

### Créer un administrateur

```bash
php -r "echo password_hash('VOTRE_MOT_DE_PASSE', PASSWORD_DEFAULT), PHP_EOL;"
```

puis, avec le hash obtenu :

```sql
INSERT INTO administrateurs (nom, prenom, email, mot_de_passe, role_id)
VALUES ('Admin', 'Regina', 'admin@example.com', '<hash>', 2);
```
