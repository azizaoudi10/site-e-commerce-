# BOLT Sports Shop

Petite boutique en ligne en PHP et MySQL : catalogue, panier, compte client, commande payée à la livraison et gestion du stock par un administrateur. Projet de démonstration : les produits sont fictifs et aucun paiement en ligne n'est traité.

## Installation

Il faut PHP 8.2 ou plus avec l'extension `mysqli`, et MySQL 8 ou MariaDB 10.6 ou plus.

1. Créer la base et un utilisateur dédié (remplacer le mot de passe) :

   ```sql
   CREATE DATABASE bolt;
   CREATE USER 'bolt'@'localhost' IDENTIFIED BY 'votre-mot-de-passe';
   GRANT ALL ON bolt.* TO 'bolt'@'localhost';
   ```

2. Charger les tables et les produits de démonstration :

   ```bash
   mysql -u bolt -p bolt < database/schema.sql
   ```

3. Lancer le site :

   ```bash
   DB_PASSWORD='votre-mot-de-passe' php -S 127.0.0.1:8000
   ```

   Sous Windows (PowerShell) : `$env:DB_PASSWORD='votre-mot-de-passe'; php -S 127.0.0.1:8000`

4. Ouvrir http://127.0.0.1:8000

Pour créer un administrateur, s'inscrire sur le site, exécuter la requête suivante, puis se reconnecter :

```sql
UPDATE users SET type = 'admin' WHERE email = 'vous@exemple.com';
```

## Configuration

| Variable | Rôle | Valeur par défaut |
| --- | --- | --- |
| `DB_HOST` | Serveur MySQL | `localhost` |
| `DB_USER` | Utilisateur | `bolt` |
| `DB_PASSWORD` | Mot de passe | vide |
| `DB_NAME` | Base | `bolt` |
| `SHOP_EMAIL` | Adresse affichée sur la page Contact | `contact@example.com` |

## Organisation

- `config.php` : connexion, session et fonctions de sécurité communes
- `header.php`, `footer.php` : gabarit de toutes les pages
- `*-update.php`, `update.php`, `update-cart.php`, `logout.php` : actions, en POST avec jeton CSRF
- `database/schema.sql` : tables et données de démonstration
- `tests/smoke.php` : test de bout en bout

## Tests

Sur une base de test fraîchement créée, avec le site lancé et les mêmes variables d'environnement :

```bash
php tests/smoke.php http://127.0.0.1:8000
```

## Avant une mise en ligne

Il manque une limite de tentatives de connexion, la vérification des adresses email et la réinitialisation du mot de passe. Le site doit être servi en HTTPS, et les dossiers `database/` et `tests/` ne doivent pas être accessibles depuis le web.

## Crédits

Projet d'origine : BOLT Sports Shop, [nayanseth/ecommerce](https://github.com/nayanseth/ecommerce). Interface : Foundation 5 (ZURB, MIT) et jQuery (MIT).

## Licence

Les modifications apportées dans ce dépôt sont sous licence MIT. Le code d'origine a été publié sans fichier de licence : il reste la propriété de son auteur. Voir `LICENSE`.
