# API NovaCorp (Laravel)

Pour le détail des tables, champs, relations et données de démonstration, consultez le [guide des données NovaCorp](./DONNEES.md).

API REST de démonstration pour une entreprise fictive. Elle utilise Laravel 13, MySQL et des jetons Bearer Sanctum. La page d'accueil propose une interface de connexion et un tableau de bord qui charge les données par les routes API protégées.

## Installation

Prérequis : PHP 8.3+, Composer et MySQL 8+.

1. Créez la base de données :

   ```sql
   CREATE DATABASE fictional_company_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Copiez `.env.example` vers `.env` et adaptez `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` à votre MySQL.
3. À la racine du projet, exécutez :

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve --host=127.0.0.1 --port=8010
   ```

L'interface web et l'API sont disponibles sur `http://127.0.0.1:8010`. Les migrations créent les tables et le seeder ajoute les données de démonstration.

## Authentification

Compte de démonstration : `admin@novacorp.test` / `DemoPass123!`.

```http
POST /api/v1/login
Content-Type: application/json

{"email":"admin@novacorp.test","password":"DemoPass123!"}
```

La réponse contient un jeton à transmettre sur les requêtes protégées :

```http
Authorization: Bearer VOTRE_JETON
Accept: application/json
```

La route de connexion est limitée à cinq tentatives par minute. Les jetons peuvent être révoqués avec `POST /api/v1/logout`.

## Interface web

Ouvrez `http://127.0.0.1:8010` après avoir démarré Laravel et MySQL. La page affiche le formulaire de connexion prérempli avec le compte de démonstration. Après la connexion, le tableau de bord utilise le jeton obtenu pour interroger `/api/v1/me`, `/api/v1/departments`, `/api/v1/products`, `/api/v1/customers` et `/api/v1/orders`. Les compteurs, le catalogue et les commandes affichés proviennent donc des réponses réelles de l'API.

Le bouton **Actualiser** recharge les données ; **Déconnexion** révoque le jeton auprès de l'API. Le jeton reste uniquement en mémoire dans la page : actualiser le navigateur ferme la session de démonstration et il faudra se reconnecter.

## Routes

| Méthode | Route | Accès | Description |
|---|---|---|---|
| GET | `/api/v1` | Public | Présentation des ressources |
| POST | `/api/v1/login` | Public | Connexion et création d'un jeton |
| GET | `/api/v1/me` | Jeton requis | Profil connecté |
| POST | `/api/v1/logout` | Jeton requis | Révocation du jeton courant |
| GET | `/api/v1/departments` | Jeton requis | Départements |
| GET | `/api/v1/departments/{id}` | Jeton requis | Un département |
| GET | `/api/v1/products` | Jeton requis | Produits |
| GET | `/api/v1/products/{id}` | Jeton requis | Un produit |
| GET | `/api/v1/customers` | Jeton requis | Clients |
| GET | `/api/v1/customers/{id}` | Jeton requis | Un client |
| GET | `/api/v1/orders` | Jeton requis | Commandes avec clients et articles |
| GET | `/api/v1/orders/{id}` | Jeton requis | Une commande détaillée |

Les listes sont paginées (15 résultats par défaut). Utilisez `?per_page=10` pour choisir une taille entre 1 et 100.

## Exemple PowerShell

```powershell
$login = Invoke-RestMethod -Method Post `
  -Uri http://127.0.0.1:8010/api/v1/login `
  -ContentType application/json `
  -Body '{"email":"admin@novacorp.test","password":"DemoPass123!"}'

Invoke-RestMethod -Uri http://127.0.0.1:8010/api/v1/products `
  -Headers @{ Authorization = "Bearer $($login.token)" }
```

Pour vérifier l'application : `php artisan test`.
