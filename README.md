# Poney Club de Bazas / Bazas Pony Club

[Français](#français) · [English](#english)

---

<a id="français"></a>

# 🇫🇷 Français

Site vitrine avec espace d'administration pour le Poney Club de Bazas.
Projet réalisé dans le cadre du titre professionnel DWWM (AFPA de Bègles).

- **Back-end** : Symfony 7.4, PHP 8.3 (local) / PHP 8.2 minimum (production), Doctrine ORM
- **Base de données** : MySQL 8.4
- **Front-end** : Twig, Bootstrap 5.3, un peu de JavaScript
- **Environnement de développement** : Docker Compose (Apache + PHP, MySQL, phpMyAdmin)
- **Production** : hébergement OVH, https://poneyclub.sarah-casabianca.fr

---

### 1. Fonctionnalités

**Site public**

- Accueil et présentation du club
- Cavalerie (liste des chevaux et poneys)
- Tarifs, par catégorie et par saison
- Blog : articles, commentaires, bouton « j'aime »
- Formulaire de contact (envoi par e-mail à la propriétaire)
- Mentions légales

**Espace d'administration** (`/admin`, réservé au rôle `ROLE_ADMIN`)

- Connexion sécurisée (mot de passe haché, protection CSRF)
- Tableau de bord
- Gestion des chevaux, des tarifs et de leurs catégories
- Gestion des articles et des catégories du blog
- Suppression des commentaires
- Personnalisation du site (couleurs, images, coordonnées)

---

### 2. Installation en local (Windows + Docker Desktop)

#### Prérequis

- Docker Desktop, **lancé** (attendre que l'indicateur soit vert)
- Git
- Un navigateur

Il n'est pas nécessaire d'installer PHP ni MySQL sur Windows : tout tourne dans les conteneurs.

#### Étape 1 : récupérer le projet

```powershell
cd C:\
git clone https://github.com/SarahCasabianca/poney-club-bazas.git
cd poney-club-bazas
```

Toutes les commandes suivantes se lancent depuis ce dossier (celui qui contient `docker-compose.yml`).

#### Étape 2 : créer les fichiers de configuration locale

Ces fichiers contiennent des réglages propres à la machine. Ils ne sont **pas** versionnés.

```powershell
copy .env.example .env
copy symfony\.env.local.example symfony\.env.local
```

- `.env` (à la racine) : variables lues par Docker Compose (identifiants MySQL).
- `symfony\.env.local` : variables lues par Symfony (`DATABASE_URL`, `MAILER_DSN`).

Dans `DATABASE_URL`, l'hôte doit rester `database` (nom du service Docker) et le port `3306`. Ne pas mettre `localhost`.

Les identifiants des fichiers d'exemple servent uniquement au développement. Ne jamais les réutiliser en production.

#### Étape 3 : démarrer les conteneurs

```powershell
docker compose up -d --build
docker compose ps
```

Les trois services (`app`, `database`, `phpmyadmin`) doivent être « running ». La base met environ 30 secondes à devenir « healthy » : l'application attend qu'elle soit prête.

#### Étape 4 : installer les dépendances PHP

Le dossier `vendor/` n'est pas versionné, il faut le recréer :

```powershell
docker compose exec app composer install
```

#### Étape 5 : créer la base de données

À faire **uniquement sur une base neuve** :

```powershell
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

> **Attention** : `doctrine:fixtures:load` vide la base avant de charger les données de démonstration. Ne jamais l'exécuter sur une base contenant des données à conserver, et jamais en production.

#### Étape 6 : créer un compte administrateur

```powershell
docker compose exec app php bin/console app:admin:create
```

La commande pose des questions (e-mail, mot de passe). Le mot de passe est haché avant d'être enregistré.

#### Étape 7 : vérifier

| Service              | Adresse                     |
| -------------------- | --------------------------- |
| Site                 | http://localhost:8080       |
| Administration       | http://localhost:8080/admin |
| phpMyAdmin           | http://localhost:8081       |
| MySQL depuis Windows | `127.0.0.1`, port `3307`    |

---

### 3. Commandes utiles

```powershell
docker compose stop                 # arrêter (la base est conservée)
docker compose start                # relancer
docker compose down                 # supprimer les conteneurs (la base est conservée)
docker compose down -v              # supprimer aussi la base : DONNÉES PERDUES
docker compose exec app bash        # ouvrir un terminal dans le conteneur PHP
```

Dans le conteneur (`/var/www/html`) :

```bash
php bin/console about
php bin/console doctrine:migrations:status
php bin/console cache:clear
```

#### Tests automatisés

```powershell
docker compose exec app php bin/phpunit --configuration phpunit.dist.xml
```

Les tests utilisent l'environnement `test` et la base `poneyclub_test`, séparée de la base de développement.

---

### 4. Structure du projet

```text
poney-club-bazas/
├── docker/php/            # Dockerfile PHP/Apache et configuration du site Apache
├── symfony/
│   ├── config/            # Configuration Symfony (sécurité, mailer, Doctrine...)
│   ├── migrations/        # Migrations Doctrine (historique de la base)
│   ├── public/            # Point d'entrée web, CSS, JavaScript, images, uploads
│   ├── src/               # Contrôleurs, entités, dépôts, formulaires, commande admin
│   ├── templates/         # Vues Twig (site public et administration)
│   ├── tests/             # Tests automatisés
│   ├── .env               # Valeurs par défaut Symfony (versionné, sans secret)
│   └── .env.local         # Réglages de la machine (non versionné)
├── .env                   # Variables Docker Compose (non versionné)
├── .env.example           # Modèle du .env
└── docker-compose.yml     # Définition des 3 services
```

---

### 5. Déploiement en production (OVH)

Le site est en ligne sur https://poneyclub.sarah-casabianca.fr.

L'hébergement utilise PHP 8.2 alors que le développement local utilise PHP 8.3. Le projet exige `php >= 8.2` et les dépendances installées doivent rester compatibles avec la version du serveur.

#### Configuration de production

À définir **sur le serveur**, jamais dans Git :

| Variable       | Valeur                                          |
| -------------- | ----------------------------------------------- |
| `APP_ENV`      | `prod`                                          |
| `APP_DEBUG`    | `0`                                             |
| `APP_SECRET`   | chaîne aléatoire unique, propre à la production |
| `DATABASE_URL` | base et utilisateur dédiés à la production      |
| `MAILER_DSN`   | SMTP réel du fournisseur de messagerie          |

Générer un secret : `php -r "echo bin2hex(random_bytes(16));"`

#### Procédure de mise en ligne

1. **Sauvegarder** la base de données de production (export depuis l'interface OVH) avant toute mise à jour.
2. Envoyer le code sur le serveur (FTP/SFTP ou `git pull`), **sans** `.env.local`, `vendor/` ni `var/`.
3. Installer les dépendances sans les outils de développement :
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
4. Appliquer les migrations :
   ```bash
   php bin/console doctrine:migrations:migrate --no-interaction
   ```
5. Vider et recréer le cache :
   ```bash
   php bin/console cache:clear --env=prod
   ```
6. Créer le compte administrateur la première fois seulement (`php bin/console app:admin:create`).
7. Vérifier le site, la connexion à `/admin` et l'envoi d'un message de test depuis le formulaire de contact.

**Ne jamais charger les fixtures en production** : elles effacent la base.

#### Points de contrôle sur le serveur

- Le dossier racine du site (DocumentRoot) pointe sur `symfony/public/`. Le code source, la configuration, les migrations, `vendor/` et les fichiers `.env` ne doivent pas être accessibles depuis le web.
- Droits d'écriture sur `var/` et `public/uploads/`.
- HTTPS activé.
- `APP_ENV=prod` et `APP_DEBUG=0` : le profiler et les pages d'erreur détaillées doivent être désactivés.

---

### 6. Sécurité

- Mots de passe hachés (`password_hashers` de Symfony), jamais stockés en clair.
- Protection CSRF sur le formulaire de connexion et sur les actions de modification et de suppression.
- Zone `/admin` protégée par `access_control` (rôle `ROLE_ADMIN`).
- Requêtes SQL paramétrées via Doctrine (protection contre l'injection SQL).
- Échappement automatique de Twig (protection contre les failles XSS).
- Aucun secret dans le dépôt : `.env`, `.env.local` et les identifiants de production restent hors de Git.
- Sauvegardes régulières de la base de données et du dossier `public/uploads/`.
- Veille hebdomadaire : `composer audit` pour détecter les dépendances vulnérables.

---

### 7. Problèmes courants

| Message                                                    | Cause                                | Solution                                                                       |
| ---------------------------------------------------------- | ------------------------------------ | ------------------------------------------------------------------------------ |
| `Unable to read the "/var/www/html/.env" environment file` | Le fichier `symfony/.env` est absent | Le récupérer depuis Git (`git pull`) ou le recréer, voir la note ci-dessous    |
| `port is already allocated` (8080, 8081 ou 3307)           | Un autre programme utilise le port   | Arrêter l'autre programme, ou changer le port dans `docker-compose.yml`        |
| Page blanche ou erreur 500 après le démarrage              | Dépendances non installées           | `docker compose exec app composer install`                                     |
| Erreur de connexion à la base                              | `DATABASE_URL` incorrect             | Vérifier que l'hôte est `database` et que les identifiants sont ceux du `.env` |

> **Note sur `symfony/.env`** : ce fichier contient seulement des valeurs par défaut sans secret. Il doit être versionné. Le `.gitignore` de la racine doit donc ignorer `/.env` (la racine uniquement) et non `.env`, sinon Git ignore aussi `symfony/.env`.

---

<a id="english"></a>

# 🇬🇧 English

Showcase website with an administration area for the Poney Club de Bazas.
Project built for the DWWM professional title (AFPA Bègles, France).

- **Back end**: Symfony 7.4, PHP 8.3 (local) / PHP 8.2 minimum (production), Doctrine ORM
- **Database**: MySQL 8.4
- **Front end**: Twig, Bootstrap 5.3, a little JavaScript
- **Development environment**: Docker Compose (Apache + PHP, MySQL, phpMyAdmin)
- **Production**: OVH hosting, https://poneyclub.sarah-casabianca.fr

---

### 1. Features

**Public website**

- Home page and club presentation
- Horses (list of horses and ponies)
- Prices, by category and by season
- Blog: articles, comments, "like" button
- Contact form (sent by e-mail to the club owner)
- Legal notice

**Administration area** (`/admin`, restricted to the `ROLE_ADMIN` role)

- Secure login (hashed password, CSRF protection)
- Dashboard
- Management of horses, prices and price categories
- Management of articles and blog categories
- Deletion of comments
- Site customization (colours, images, contact details)

---

### 2. Local installation (Windows + Docker Desktop)

#### Requirements

- Docker Desktop, **running** (wait until its indicator is green)
- Git
- A web browser

You do not need to install PHP or MySQL on Windows: everything runs in containers.

#### Step 1: get the project

```powershell
cd C:\
git clone https://github.com/SarahCasabianca/poney-club-bazas.git
cd poney-club-bazas
```

Run all the following commands from this folder (the one containing `docker-compose.yml`).

#### Step 2: create the local configuration files

These files hold machine-specific settings. They are **not** versioned.

```powershell
copy .env.example .env
copy symfony\.env.local.example symfony\.env.local
```

- `.env` (project root): variables read by Docker Compose (MySQL credentials).
- `symfony\.env.local`: variables read by Symfony (`DATABASE_URL`, `MAILER_DSN`).

In `DATABASE_URL`, the host must stay `database` (the Docker service name) and the port `3306`. Do not use `localhost`.

The credentials in the example files are for development only. Never reuse them in production.

#### Step 3: start the containers

```powershell
docker compose up -d --build
docker compose ps
```

The three services (`app`, `database`, `phpmyadmin`) must show "running". The database takes about 30 seconds to become "healthy": the application waits for it.

#### Step 4: install the PHP dependencies

The `vendor/` folder is not versioned, so it must be recreated:

```powershell
docker compose exec app composer install
```

#### Step 5: create the database

Do this **on a new, empty database only**:

```powershell
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

> **Warning**: `doctrine:fixtures:load` empties the database before loading the demo data. Never run it on a database that holds data you want to keep, and never in production.

#### Step 6: create an administrator account

```powershell
docker compose exec app php bin/console app:admin:create
```

The command asks questions (e-mail, password). The password is hashed before being saved.

#### Step 7: check

| Service            | Address                     |
| ------------------ | --------------------------- |
| Website            | http://localhost:8080       |
| Administration     | http://localhost:8080/admin |
| phpMyAdmin         | http://localhost:8081       |
| MySQL from Windows | `127.0.0.1`, port `3307`    |

---

### 3. Useful commands

```powershell
docker compose stop                 # stop (the database is kept)
docker compose start                # start again
docker compose down                 # remove the containers (the database is kept)
docker compose down -v              # also remove the database: DATA LOST
docker compose exec app bash        # open a shell in the PHP container
```

Inside the container (`/var/www/html`):

```bash
php bin/console about
php bin/console doctrine:migrations:status
php bin/console cache:clear
```

#### Automated tests

```powershell
docker compose exec app php bin/phpunit --configuration phpunit.dist.xml
```

The tests use the `test` environment and the `poneyclub_test` database, separate from the development database.

---

### 4. Project structure

```text
poney-club-bazas/
├── docker/php/            # PHP/Apache Dockerfile and Apache site configuration
├── symfony/
│   ├── config/            # Symfony configuration (security, mailer, Doctrine...)
│   ├── migrations/        # Doctrine migrations (database history)
│   ├── public/            # Web entry point, CSS, JavaScript, images, uploads
│   ├── src/               # Controllers, entities, repositories, forms, admin command
│   ├── templates/         # Twig views (public site and administration)
│   ├── tests/             # Automated tests
│   ├── .env               # Symfony default values (versioned, no secret)
│   └── .env.local         # Machine-specific settings (not versioned)
├── .env                   # Docker Compose variables (not versioned)
├── .env.example           # Template for .env
└── docker-compose.yml     # Definition of the 3 services
```

---

### 5. Production deployment (OVH)

The site is live at https://poneyclub.sarah-casabianca.fr.

The hosting runs PHP 8.2 while local development runs PHP 8.3. The project requires `php >= 8.2`, and the installed dependencies must stay compatible with the server's PHP version.

#### Production configuration

Set these **on the server**, never in Git:

| Variable       | Value                                        |
| -------------- | -------------------------------------------- |
| `APP_ENV`      | `prod`                                       |
| `APP_DEBUG`    | `0`                                          |
| `APP_SECRET`   | unique random string, specific to production |
| `DATABASE_URL` | dedicated production database and user       |
| `MAILER_DSN`   | real SMTP settings from the e-mail provider  |

Generate a secret: `php -r "echo bin2hex(random_bytes(16));"`

#### Deployment procedure

1. **Back up** the production database (export from the OVH interface) before any update.
2. Upload the code to the server (FTP/SFTP or `git pull`), **without** `.env.local`, `vendor/` or `var/`.
3. Install the dependencies without development tools:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
4. Apply the migrations:
   ```bash
   php bin/console doctrine:migrations:migrate --no-interaction
   ```
5. Clear and rebuild the cache:
   ```bash
   php bin/console cache:clear --env=prod
   ```
6. Create the administrator account the first time only (`php bin/console app:admin:create`).
7. Check the site, the `/admin` login and send a test message from the contact form.

**Never load the fixtures in production**: they erase the database.

#### Server checklist

- The web root (DocumentRoot) points to `symfony/public/`. Source code, configuration, migrations, `vendor/` and `.env` files must not be reachable from the web.
- Write permission on `var/` and `public/uploads/`.
- HTTPS enabled.
- `APP_ENV=prod` and `APP_DEBUG=0`: the profiler and detailed error pages must be disabled.

---

### 6. Security

- Passwords are hashed (Symfony `password_hashers`), never stored in clear text.
- CSRF protection on the login form and on edit and delete actions.
- `/admin` is protected by `access_control` (`ROLE_ADMIN`).
- Parameterized SQL queries through Doctrine (protection against SQL injection).
- Twig automatic escaping (protection against XSS).
- No secret in the repository: `.env`, `.env.local` and production credentials stay out of Git.
- Regular backups of the database and of the `public/uploads/` folder.
- Weekly watch: `composer audit` to detect vulnerable dependencies.

---

### 7. Troubleshooting

| Message                                                    | Cause                              | Solution                                                                         |
| ---------------------------------------------------------- | ---------------------------------- | -------------------------------------------------------------------------------- |
| `Unable to read the "/var/www/html/.env" environment file` | The `symfony/.env` file is missing | Get it back from Git (`git pull`) or recreate it, see the note below             |
| `port is already allocated` (8080, 8081 or 3307)           | Another program uses the port      | Stop the other program, or change the port in `docker-compose.yml`               |
| Blank page or 500 error after startup                      | Dependencies not installed         | `docker compose exec app composer install`                                       |
| Database connection error                                  | Wrong `DATABASE_URL`               | Check that the host is `database` and that the credentials match the `.env` file |

> **Note about `symfony/.env`**: this file only holds default values with no secret. It must be versioned. The root `.gitignore` must therefore ignore `/.env` (root only) and not `.env`, otherwise Git also ignores `symfony/.env`.
