# Données de démonstration NovaCorp

Ce document décrit les données enregistrées dans la base MySQL `fictional_company_api` et les réponses que l'API permet de consulter. NovaCorp, ses clients, ses coordonnées et ses commandes sont entièrement fictifs.

## Contenu de la base

Après `php artisan migrate --seed`, les tables métier contiennent :

| Table | Nombre d'enregistrements | Contenu |
|---|---:|---|
| `users` | 1 | Compte de démonstration pour se connecter à l'API |
| `departments` | 3 | Services de l'entreprise |
| `products` | 4 | Produits vendus par NovaCorp |
| `customers` | 3 | Entreprises clientes fictives |
| `orders` | 3 | Commandes de ces clients |
| `order_items` | 6 | Lignes de produits des commandes |
| `personal_access_tokens` | Variable | Jetons créés à chaque connexion à l'API |

Les autres tables Laravel, telles que `migrations`, `cache`, `jobs`, `sessions` et `password_reset_tokens`, servent au fonctionnement du framework. Elles ne contiennent pas le catalogue ni les exemples de commandes décrits ci-dessous.

## Compte de connexion

| Champ | Valeur |
|---|---|
| Nom | Admin NovaCorp |
| Adresse e-mail | `admin@novacorp.test` |
| Mot de passe de démonstration | `DemoPass123!` |

Le mot de passe est enregistré sous forme de hachage dans `users`, et non en texte clair. La connexion à `POST /api/v1/login` renvoie un jeton Sanctum : la valeur en clair est à transmettre dans l'en-tête `Authorization: Bearer <jeton>`. Seul son hachage est conservé dans `personal_access_tokens`. `POST /api/v1/logout` révoque le jeton utilisé pour cette requête.

> Ce compte et ce mot de passe sont réservés au développement et à la démonstration. Ne les utilisez pas en production.

## Départements

La table `departments` contient :

| ID indicatif | Nom | Description | Lieu |
|---:|---|---|---|
| 1 | Direction | Pilotage et stratégie de NovaCorp. | Paris |
| 2 | Informatique | Infrastructure et développement logiciel. | Lyon |
| 3 | Ventes | Relations commerciales et service client. | Marseille |

Chaque département possède également les champs techniques `id`, `created_at` et `updated_at`. Le nom est unique.

## Produits

La table `products` contient :

| Référence (SKU) | Nom | Description | Catégorie | Prix | Stock | État |
|---|---|---|---|---:|---:|---|
| `NC-LAP-001` | NovaBook Pro 14 | Ordinateur portable professionnel, 16 Go RAM. | Informatique | 1 299,90 € | 24 | `active` |
| `NC-MON-002` | Écran NovaView 27 | Écran IPS 27 pouces, résolution QHD. | Périphériques | 349,50 € | 38 | `active` |
| `NC-PHO-003` | NovaPhone X | Smartphone professionnel avec 256 Go de stockage. | Téléphonie | 899,00 € | 16 | `active` |
| `NC-DOCK-004` | Station NovaDock | Station d’accueil USB-C avec double sortie vidéo. | Accessoires | 189,00 € | 52 | `active` |

Champs disponibles : `id`, `sku`, `name`, `description`, `category`, `price`, `stock`, `status`, `created_at` et `updated_at`. Chaque référence SKU est unique. Les prix sont enregistrés avec deux décimales.

## Clients

La table `customers` contient des clients fictifs :

| Entreprise | Personne à contacter | Adresse e-mail | Téléphone | Ville |
|---|---|---|---|---|
| Atelier du Canal | Camille Martin | `camille@atelier-canal.test` | `+33 1 40 00 10 10` | Paris |
| Groupe Montclair | Noah Bernard | `noah@montclair.test` | `+33 4 72 00 20 20` | Lyon |
| Studio Azur | Inès Petit | `ines@studio-azur.test` | `+33 4 91 00 30 30` | Marseille |

Champs disponibles : `id`, `company_name`, `contact_name`, `email`, `phone`, `city`, `created_at` et `updated_at`. L'adresse e-mail est unique.

## Commandes et contenu

La table `orders` relie chaque commande à un client avec `customer_id`. Les lignes associées sont conservées dans `order_items` : chacune pointe vers sa commande et son produit, et enregistre la quantité ainsi que le prix unitaire appliqué.

### `NC-2026-001`

- **Client :** Atelier du Canal
- **Date :** 18 novembre 2026
- **État :** `paid` (payée)
- **Total :** 1 677,90 €
- **Articles :**
  - 1 × NovaBook Pro 14 à 1 299,90 € = 1 299,90 €
  - 2 × Station NovaDock à 189,00 € = 378,00 €

### `NC-2026-002`

- **Client :** Groupe Montclair
- **Date :** 24 novembre 2026
- **État :** `shipped` (expédiée)
- **Total :** 1 947,50 €
- **Articles :**
  - 3 × Écran NovaView 27 à 349,50 € = 1 048,50 €
  - 1 × NovaPhone X à 899,00 € = 899,00 €

### `NC-2026-003`

- **Client :** Studio Azur
- **Date :** 1 décembre 2026
- **État :** `processing` (en préparation)
- **Total :** 1 649,40 €
- **Articles :**
  - 1 × NovaBook Pro 14 à 1 299,90 € = 1 299,90 €
  - 1 × Écran NovaView 27 à 349,50 € = 349,50 €

Champs de `orders` : `id`, `customer_id`, `order_number`, `status`, `total`, `ordered_at`, `created_at` et `updated_at`. Le numéro de commande est unique. Champs de `order_items` : `id`, `order_id`, `product_id`, `quantity`, `unit_price`, `created_at` et `updated_at`.

## Relations entre les données

```text
customers 1 ─── plusieurs orders
orders    1 ─── plusieurs order_items
products  1 ─── plusieurs order_items
```

Les réponses de `GET /api/v1/orders` et `GET /api/v1/orders/{id}` incluent le client et les articles de la commande, avec les informations de chaque produit. La suppression d'un client référencé par une commande est empêchée ; les lignes d'une commande sont supprimées avec cette commande.

## Consulter les données dans l'API

À l'exception de la présentation `GET /api/v1`, il faut d'abord se connecter sur `POST /api/v1/login`, puis ajouter le jeton obtenu à chaque requête :

```http
Authorization: Bearer VOTRE_JETON
Accept: application/json
```

| Méthode | URL | Données renvoyées |
|---|---|---|
| GET | `/api/v1` | Nom, version et liste des ressources de l'API |
| GET | `/api/v1/me` | Compte associé au jeton |
| GET | `/api/v1/departments` | Liste paginée des départements |
| GET | `/api/v1/departments/1` | Département d'identifiant 1 |
| GET | `/api/v1/products` | Liste paginée des produits |
| GET | `/api/v1/products/1` | Produit d'identifiant 1 |
| GET | `/api/v1/customers` | Liste paginée des clients |
| GET | `/api/v1/customers/1` | Client d'identifiant 1 |
| GET | `/api/v1/orders` | Liste paginée des commandes, avec clients et articles |
| GET | `/api/v1/orders/1` | Commande d'identifiant 1 avec ses détails |
| POST | `/api/v1/logout` | Révoque le jeton courant |

> Les routes `{id}` utilisent l'identifiant entier de la base, pas le SKU ni le numéro de commande. Pour obtenir un élément par son identifiant à coup sûr, commencez par appeler sa route de liste et utilisez l'`id` renvoyé. Le filtrage direct par SKU n'est pas implémenté.

Les listes utilisent 15 résultats par défaut. Le paramètre `?per_page=2` permet de demander une taille comprise entre 1 et 100.

## Recréer les données

Depuis la racine du projet, la commande suivante applique les migrations et ajoute les données sans créer de doublons lors des exécutions répétées :

```bash
php artisan migrate --seed
```

Le seeder est dans `database/seeders/DemoCompanySeeder.php`. Il crée ou met à jour le compte, les départements, les produits et les clients ; il actualise également les lignes d'articles des commandes de démonstration.
