# Poney Club de Bazas / Bazas Pony Club

[Français](#français) · [English](#english)

---

<a id="français"></a>

# 🇫🇷 Français

Site vitrine avec espace d'administration pour le Poney Club de Bazas.
Projet réalisé dans le cadre du titre professionnel DWWM (AFPA de Bègles).

- **Back-end** : Symfony 7.4, PHP 8.3 (local et production), PHP 8.2 minimum, Doctrine ORM
- **Base de données** : MySQL 8.4
- **Front-end** : Twig, Bootstrap 5.3, un peu de JavaScript
- **Environnement de développement** : Docker Compose (Apache + PHP, MySQL, phpMyAdmin)
- **E-mails** : Symfony Mailer, Mailtrap (sandbox) pour les tests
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
- Facultatif : un compte Mailtrap (gratuit) pour tester le formulaire de contact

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
- `symfony\.env.local` : variables lues par Symfony.

| Variable | Rôle | Valeur en local |
|---|---|---|
| `APP_ENV` | environnement Symfony | `dev` |
| `DATABASE_URL` | connexion à la base | hôte `database` (nom du service Docker), port `3306`. Ne pas mettre `localhost` |
| `MAILER_DSN` | serveur d'envoi des e-mails | `null://null` (aucun envoi) ou le DSN d'une boîte sandbox Mailtrap |
| `CONTACT_FROM` | expéditeur des messages du formulaire de contact | facultatif, valeur par défaut dans `symfony/.env` |
| `CONTACT_TO` | destinataire des messages du formulaire de contact | facultatif, valeur par défaut dans `symfony/.env` |

**Tester le formulaire de contact** : avec `MAILER_DSN=null://null`, le site affiche « message envoyé » mais rien ne part. Pour voir les messages, créer une boîte dans Mailtrap (Email Testing → Inboxes), ouvrir l'onglet **Integration**, choisir **Symfony** et copier le DSN dans `symfony\.env.local` :

```
MAILER_DSN=smtp://IDENTIFIANT:MOTDEPASSE@sandbox.smtp.mailtrap.io:2525
```

Les messages arrivent alors dans la boîte Mailtrap, jamais dans une vraie boîte mail.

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

| Service | Adresse |
|---|---|
| Site | http://localhost:8080 |
| Administration | http://localhost:8080/admin |
| phpMyAdmin | http://localhost:8081 |
| MySQL depuis Windows | `127.0.0.1`, port `3307` |

En mode `dev`, la barre de debug Symfony s'affiche en bas des pages. Si elle n'apparaît pas, le site ne tourne pas en `dev` (voir la section 7).

---

### 3. Commandes utiles

```powershell
docker compose stop                 # arrêter (la base est conservée)
docker compose start                # relancer
docker compose down                 # supprimer les conteneurs (la base est conservée)
docker compose down -v              # supprimer aussi la base : DONNÉES PERDUES
docker compose exec app bash        # ouvrir un terminal dans le conteneur PHP
docker compose logs app --tail 40   # afficher les dernières erreurs PHP et Apache
```

Dans le conteneur (`/var/www/html`) :

```bash
php bin/console about
php bin/console debug:dotenv                 # valeurs des variables d'environnement réellement utilisées
php bin/console doctrine:migrations:status
php bin/console cache:clear
```

Le projet n'utilise pas Monolog : il n'y a pas de fichier `var/log/dev.log`. Les erreurs sont visibles avec `docker compose logs app`.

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
│   ├── .env.local.example # Modèle du .env.local
│   └── .env.local         # Réglages de la machine (non versionné)
├── .env                   # Variables Docker Compose (non versionné)
├── .env.example           # Modèle du .env
└── docker-compose.yml     # Définition des 3 services
```

---

### 5. Déploiement en production (OVH, sans SSH)

Le site est en ligne sur https://poneyclub.sarah-casabianca.fr.

L'offre d'hébergement OVH utilisée **n'a pas d'accès SSH** (pas de terminal sur le serveur). Les fichiers sont envoyés en **SFTP** (transfert chiffré) et la base est gérée avec le phpMyAdmin d'OVH. Il n'est pas possible de lancer `composer` ni `php bin/console` sur le serveur : tout ce qui demande ces commandes est préparé sur l'ordinateur, puis envoyé.

L'hébergement est configuré en PHP 8.3, comme en local. Le projet exige `php >= 8.2`.

#### Principe

- Le projet (`C:\poney-club-bazas`) reste le seul endroit où l'on code.
- Pour chaque mise en ligne, on prépare une **copie de production** dans un dossier séparé, hors de Git (`C:\poney-club-bazas-prod`). C'est cette copie qui est envoyée sur le serveur.
- Pour une mise à jour importante, la nouvelle version est envoyée dans un **nouveau dossier** sur le serveur, puis le sous-domaine est basculé dessus. L'ancienne version reste disponible pour un retour arrière.

#### Outils

- **SFTP** : à activer dans l'espace client OVH (Hébergement → onglet **FTP - SSH** → utilisateur → Modifier → protocoles « FTP et SFTP »). Le serveur, l'utilisateur et le chemin du répertoire home sont indiqués dans ce même onglet.
- **VS Code + extension SFTP** (Natizyskunk) pour envoyer les fichiers. Configuration dans `.vscode/sftp.json` de la copie de production :
  ```json
  {
    "name": "OVH prod",
    "host": "ftp.clusterXXX.hosting.ovh.net",
    "protocol": "sftp",
    "port": 22,
    "username": "LOGIN_FTP",
    "remotePath": "/CHEMIN_HOME/poneyclub-v2",
    "uploadOnSave": false,
    "ignore": [".vscode"]
  }
  ```
  Le mot de passe n'est pas écrit dans ce fichier : l'extension le demande à la connexion.
- **Commande `sftp` de Windows** (client OpenSSH intégré) pour les sauvegardes et les petites opérations (`ls`, `get -r`, `put -r`, `mkdir`).

À la première connexion, `sftp` affiche l'empreinte du serveur et demande confirmation : répondre `yes`. Si un jour un avertissement « REMOTE HOST IDENTIFICATION HAS CHANGED » apparaît, ne pas continuer.

#### Configuration de production

À écrire dans le fichier `.env.local` de la copie de production (et donc du serveur), jamais dans Git :

| Variable | Valeur |
|---|---|
| `APP_ENV` | `prod` |
| `APP_DEBUG` | `0` |
| `APP_SECRET` | chaîne aléatoire unique, propre à la production |
| `DATABASE_URL` | `mysql://UTILISATEUR:MOTDEPASSE@SERVEUR:3306/NOM_BASE?serverVersion=8.0&charset=utf8mb4`, avec les informations de l'onglet **Bases de données** de l'espace client OVH (`serverVersion` = version MySQL affichée par OVH) |
| `MAILER_DSN` | DSN Mailtrap (sandbox pour la démonstration) |
| `CONTACT_FROM` | adresse expéditrice des messages du formulaire de contact |
| `CONTACT_TO` | adresse qui reçoit les messages du formulaire de contact |

Générer un secret (depuis `C:\poney-club-bazas`, conteneurs lancés) :

```powershell
docker compose exec app php -r "echo bin2hex(random_bytes(16));"
```

Les caractères spéciaux d'un mot de passe placé dans `DATABASE_URL` ou `MAILER_DSN` doivent être encodés (`@` → `%40`, `:` → `%3A`, `/` → `%2F`, `#` → `%23`).

> **Envoi réel des e-mails** : la sandbox Mailtrap capture les messages sans les remettre. Pour un usage réel, utiliser Mailtrap Email Sending (domaine vérifié par des enregistrements DNS SPF/DKIM) ou le SMTP d'une adresse e-mail du domaine. `CONTACT_FROM` doit alors être une adresse de ce domaine.

#### Préparer la copie de production (sur l'ordinateur)

1. **Committer** le travail en cours dans le projet, pour que la copie corresponde à une version identifiable.
2. **Copier le contenu** de `C:\poney-club-bazas\symfony` (pas le dossier lui-même) dans `C:\poney-club-bazas-prod`, fichiers cachés compris (`.env`, `.htaccess`...). `composer.json`, `public/`, `src/`... doivent se trouver directement à la racine de la copie.
3. **Supprimer** de la copie : `var/`, `tests/`, `.phpunit.cache/`, `phpunit.dist.xml`, `.env.test`, `.git/`, le `.env.local` de développement et `vendor/`.
4. **Créer** les dossiers vides `var/`, `public/uploads/blog/` et `public/images/horses/uploads/`.
5. **Installer les dépendances de production** dans la copie, avec un conteneur Composer temporaire :
   ```powershell
   docker run --rm -v C:\poney-club-bazas-prod:/app -w /app composer:2 install --no-dev --optimize-autoloader --no-scripts
   ```
   - `--no-dev` : sans les outils de développement (PHPUnit, Maker, profiler) ;
   - `--optimize-autoloader` : chargement des classes plus rapide ;
   - `--no-scripts` : ne lance pas les commandes Symfony automatiques, qui ont besoin de la base et de la configuration de production.

   Le `vendor/` du projet de développement n'est pas modifié.
6. **Créer le `.env.local` de production** dans la copie (voir le tableau ci-dessus). Vérifier qu'il ne reste aucune valeur d'exemple (`UTILISATEUR`, `MOTDEPASSE`, `IDENTIFIANT`...).

#### Première mise en ligne

1. **Base de données** : créer une base MySQL dans l'espace client OVH (onglet **Bases de données**) et reporter ses informations dans `DATABASE_URL`.
2. **Envoi** : ouvrir `C:\poney-club-bazas-prod` dans VS Code, clic droit dans l'arborescence → **Upload Folder**. Suivre la progression dans le panneau Sortie (`Ctrl+Shift+U` → `sftp`). L'envoi prend plusieurs minutes (environ 5 000 fichiers, surtout dans `vendor/`).
3. **Vérifier l'envoi** avec `sftp` : `ls -a poneyclub-v2` doit montrer `.env.local`, `var`, `vendor`... et `ls -a poneyclub-v2/public` doit montrer `.htaccess` et `index.php`. Créer avec `mkdir` les dossiers vides qui manqueraient.
4. **Tables** : exporter la base locale depuis phpMyAdmin (http://localhost:8081, onglet « Exporter », format SQL), puis l'importer dans le phpMyAdmin d'OVH (onglet « Importer »). **Ne pas importer les données de démonstration** si elles ne doivent pas apparaître en production.
5. **Compte administrateur** : comme `app:admin:create` ne peut pas être lancée sur le serveur, générer le mot de passe haché en local :
   ```powershell
   docker compose exec app php bin/console security:hash-password
   ```
   puis insérer ou modifier la ligne dans la table `admin` de la base OVH (colonnes `email`, `password`, `pseudo`) avec phpMyAdmin.
6. **Domaine** : dans l'espace client OVH, onglet **Multisite**, ajouter le sous-domaine avec comme dossier racine `poneyclub-v2/public`. Activer le certificat SSL (HTTPS).
7. **Vérification** : voir « Tests après mise en ligne ».

#### Mise à jour importante (nouvelle version complète)

C'est la procédure utilisée pour passer de `poneyclub` à `poneyclub-v2`.

1. **Sauvegarder** l'existant :
   - la base de production : phpMyAdmin d'OVH → Exporter → SQL ;
   - les fichiers qui n'existent que sur le serveur : le `.env.local` de production et les images envoyées depuis l'administration en ligne (`public/uploads/`, `public/images/horses/uploads/`). Le reste (code, `vendor/`, cache) se reconstruit à partir du dépôt.
   ```
   sftp LOGIN_FTP@ftp.clusterXXX.hosting.ovh.net
   lmkdir C:\sauvegarde-ovh
   lcd C:\sauvegarde-ovh
   get ANCIEN_DOSSIER/.env.local
   get -r ANCIEN_DOSSIER/public/uploads
   get -r ANCIEN_DOSSIER/public/images
   bye
   ```
   (`lcd`, `lmkdir`, `lpwd` agissent sur l'ordinateur ; `cd`, `ls`, `mkdir` sur le serveur.)
2. **Préparer la copie de production** (voir plus haut). Pour `DATABASE_URL`, reprendre la ligne du `.env.local` sauvegardé.
3. **Envoyer** la copie dans un **nouveau dossier** du serveur (par exemple `poneyclub-v2`), à côté de l'ancien.
4. **Recopier les images** envoyées depuis l'administration en ligne, sinon la base pointe vers des fichiers absents :
   ```
   lcd C:\sauvegarde-ovh
   put -r uploads NOUVEAU_DOSSIER/public
   put -r images/horses/uploads NOUVEAU_DOSSIER/public/images/horses
   ```
5. **Vérifier la structure de la base** : dans le phpMyAdmin d'OVH, la table `doctrine_migration_versions` doit contenir toutes les migrations du dossier `migrations/`. S'il en manque, exécuter le SQL des migrations manquantes (méthode `up()`) dans l'onglet SQL, après la sauvegarde. Les données de production sont conservées.
6. **Basculer** : onglet **Multisite** → sous-domaine → Modifier → dossier racine `NOUVEAU_DOSSIER/public`. La prise en compte peut prendre quelques minutes.
7. **Tester** (voir ci-dessous).
8. **Retour arrière** en cas de problème : remettre l'ancien dossier racine dans le Multisite (et réimporter la sauvegarde SQL si la base a été modifiée). Supprimer l'ancien dossier quelques jours après, une fois la nouvelle version validée.

#### Petite mise à jour (quelques fichiers)

1. **Sauvegarder** la base de production si la modification la concerne.
2. Envoyer uniquement les fichiers modifiés (VS Code : clic droit sur le fichier → **Upload File**).
3. Si la structure de la base a changé, exécuter le SQL des nouvelles migrations dans le phpMyAdmin d'OVH.
4. Vider le contenu de `var/cache/` sur le serveur : en production, la configuration et les templates Twig sont mis en cache.

Ne jamais envoyer la copie entière par-dessus la version en ligne avec une synchronisation qui supprime les fichiers absents : les images ajoutées depuis l'administration en ligne et le `.env.local` du serveur seraient effacés.

**Ne jamais charger les fixtures en production** : elles effacent la base.

#### Tests après mise en ligne

Faire les tests en navigation privée.

1. Accueil en HTTPS, avec le logo et les bannières.
2. Pages publiques : cavalerie, tarifs, blog (un article), contact, mentions légales. Les photos doivent s'afficher.
3. `/_profiler` renvoie une erreur 404 (preuve que le site tourne en `prod`).
4. Connexion à `/admin`.
5. Ajout d'une photo à un cheval depuis l'administration (test des droits d'écriture), puis suppression.
6. Envoi d'un message depuis le formulaire de contact : message de confirmation vert, message reçu dans Mailtrap.
7. Commentaire et « j'aime » sur un article, puis suppression du commentaire depuis l'administration.

#### Diagnostic en production

En `prod`, Symfony n'affiche pas le détail des erreurs. Pour les lire : espace client OVH → hébergement → onglet **Logs** → **HTTP error logs** (affichage en direct, à ouvrir avant de reproduire l'erreur).

Le formulaire de contact enregistre la cause technique d'un échec d'envoi avec `error_log()` (ligne `Contact mailer error: ...` dans ces logs), tout en affichant au visiteur un message simple.

#### Points de contrôle sur le serveur

- Le dossier racine du site pointe sur `public/`. Le code source, la configuration, les migrations, `vendor/` et les fichiers `.env` ne sont pas accessibles depuis le web.
- Droits d'écriture sur `var/`, `public/uploads/` et `public/images/horses/uploads/`. Sur l'hébergement mutualisé OVH, PHP tourne avec l'utilisateur FTP, ces dossiers sont donc normalement accessibles en écriture. Sinon : `chmod 755` depuis `sftp`.
- HTTPS activé.
- `APP_ENV=prod` et `APP_DEBUG=0` : le profiler et les pages d'erreur détaillées sont désactivés.
- Pas de dossier `.git`, `tests/` ni de `.env.local` de développement sur le serveur.

---

### 6. Sécurité

- Mots de passe hachés (`password_hashers` de Symfony), jamais stockés en clair.
- Protection CSRF sur le formulaire de connexion et sur les actions de modification et de suppression.
- Zone `/admin` protégée par `access_control` (rôle `ROLE_ADMIN`).
- Requêtes SQL paramétrées via Doctrine (protection contre l'injection SQL).
- Échappement automatique de Twig (protection contre les failles XSS).
- Aucun secret dans le dépôt : `.env`, `.env.local` et les identifiants de production restent hors de Git. La copie de production est placée en dehors du dépôt.
- Transferts de fichiers chiffrés (SFTP), vérification de l'empreinte du serveur.
- Erreurs techniques enregistrées dans les logs, message générique affiché au visiteur.
- Sauvegardes de la base de données et des dossiers d'upload avant chaque mise en ligne.
- Veille hebdomadaire : `composer audit` pour détecter les dépendances vulnérables.

---

### 7. Problèmes courants

#### En local

| Message | Cause | Solution |
|---|---|---|
| `Conflict. The container name "/poneyclub_db" is already in use` | D'anciens conteneurs du projet existent encore | `docker rm -f poneyclub_app poneyclub_db poneyclub_pma`, puis relancer `docker compose up -d --build` |
| `Unable to read the "/var/www/html/.env" environment file` | Le fichier `symfony/.env` est absent | Le récupérer depuis Git (`git pull`) ou le recréer, voir la note ci-dessous |
| `port is already allocated` (8080, 8081 ou 3307) | Un autre programme utilise le port | Arrêter l'autre programme, ou changer le port dans `docker-compose.yml` |
| Page blanche ou erreur 500 après le démarrage | Dépendances non installées | `docker compose exec app composer install` |
| Erreur de connexion à la base | `DATABASE_URL` incorrect | Vérifier que l'hôte est `database` et que les identifiants sont ceux du `.env` |
| `You have requested a non-existent parameter "..."` | Cache de configuration obsolète | `docker compose exec app php bin/console cache:clear` |
| Pas de barre de debug, erreurs 500 sans détail, modifications de config ignorées | Le site tourne en `prod` alors que `APP_ENV=dev` | Vérifier que `public/index.php` crée le noyau avec `$context['APP_ENV']` (et non `'prod'` écrit en dur), puis vider le cache |
| `no configuration file provided: not found` | Commande `docker compose` lancée hors du dossier du projet | Se placer dans `C:\poney-club-bazas` |
| `tail: cannot open 'var/log/dev.log'` | Pas de Monolog dans le projet | Lire les erreurs avec `docker compose logs app --tail 40` |
| Le formulaire de contact affiche « Merci de réessayer plus tard » | L'envoi vers le serveur SMTP a échoué | Vérifier `MAILER_DSN` (identifiants Mailtrap), puis lire la ligne `Contact mailer error` dans `docker compose logs app` |

#### Au déploiement

| Message | Cause | Solution |
|---|---|---|
| `sftp` : `Connection closed` juste après la connexion | SFTP non activé pour l'utilisateur, ou mot de passe refusé | Activer « FTP et SFTP » dans l'onglet FTP - SSH, vérifier le mot de passe FTP (différent de celui du compte OVH et de la base) |
| `Composer could not find a composer.json file in /app` | Le dossier `symfony` a été copié au lieu de son contenu | Remonter le contenu de `symfony/` à la racine de la copie de production |
| `getaddrinfo for ... failed: Name or service not known` | Valeur d'exemple restée dans `DATABASE_URL` | Mettre le vrai serveur MySQL OVH (`xxxxx.mysql.db`), renvoyer `.env.local`, vider `var/cache/` |
| `No route found for "GET /uploads/..."` | Images de l'administration non recopiées après la bascule | Recopier `public/uploads/` et `public/images/horses/uploads/` depuis la sauvegarde |
| Erreur 500 partout après la bascule | `.env.local` incorrect ou absent | Lire les HTTP error logs OVH, corriger `.env.local`, vider `var/cache/` |
| Accueil OK mais 404 sur les autres pages | `public/.htaccess` absent | Vérifier avec `ls -a` et le renvoyer |
| Ancien site toujours affiché | Modification du Multisite pas encore appliquée | Attendre quelques minutes, recharger en navigation privée |

> **Note sur `symfony/.env`** : ce fichier contient seulement des valeurs par défaut sans secret. Il doit être versionné. Le `.gitignore` de la racine doit donc ignorer `/.env` (la racine uniquement) et non `.env`, sinon Git ignore aussi `symfony/.env`.


---

<a id="english"></a>

# 🇬🇧 English

Showcase website with an administration area for the Poney Club de Bazas.
Project built for the DWWM professional title (AFPA Bègles, France).

- **Back end**: Symfony 7.4, PHP 8.3 (local and production), PHP 8.2 minimum, Doctrine ORM
- **Database**: MySQL 8.4
- **Front end**: Twig, Bootstrap 5.3, a little JavaScript
- **Development environment**: Docker Compose (Apache + PHP, MySQL, phpMyAdmin)
- **E-mails**: Symfony Mailer, Mailtrap (sandbox) for testing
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
- Optional: a (free) Mailtrap account to test the contact form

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
- `symfony\.env.local`: variables read by Symfony.

| Variable | Purpose | Local value |
|---|---|---|
| `APP_ENV` | Symfony environment | `dev` |
| `DATABASE_URL` | database connection | host `database` (the Docker service name), port `3306`. Do not use `localhost` |
| `MAILER_DSN` | e-mail sending server | `null://null` (nothing is sent) or the DSN of a Mailtrap sandbox inbox |
| `CONTACT_FROM` | sender of the contact form messages | optional, default value in `symfony/.env` |
| `CONTACT_TO` | recipient of the contact form messages | optional, default value in `symfony/.env` |

**Testing the contact form**: with `MAILER_DSN=null://null`, the site says "message sent" but nothing is sent. To see the messages, create an inbox in Mailtrap (Email Testing → Inboxes), open the **Integration** tab, choose **Symfony** and copy the DSN into `symfony\.env.local`:

```
MAILER_DSN=smtp://USERNAME:PASSWORD@sandbox.smtp.mailtrap.io:2525
```

Messages then arrive in the Mailtrap inbox, never in a real mailbox.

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

| Service | Address |
|---|---|
| Website | http://localhost:8080 |
| Administration | http://localhost:8080/admin |
| phpMyAdmin | http://localhost:8081 |
| MySQL from Windows | `127.0.0.1`, port `3307` |

In `dev` mode, the Symfony debug toolbar appears at the bottom of the pages. If it does not, the site is not running in `dev` (see section 7).

---

### 3. Useful commands

```powershell
docker compose stop                 # stop (the database is kept)
docker compose start                # start again
docker compose down                 # remove the containers (the database is kept)
docker compose down -v              # also remove the database: DATA LOST
docker compose exec app bash        # open a shell in the PHP container
docker compose logs app --tail 40   # show the latest PHP and Apache errors
```

Inside the container (`/var/www/html`):

```bash
php bin/console about
php bin/console debug:dotenv                 # environment variable values actually in use
php bin/console doctrine:migrations:status
php bin/console cache:clear
```

The project does not use Monolog: there is no `var/log/dev.log` file. Errors are shown by `docker compose logs app`.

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
│   ├── .env.local.example # Template for .env.local
│   └── .env.local         # Machine-specific settings (not versioned)
├── .env                   # Docker Compose variables (not versioned)
├── .env.example           # Template for .env
└── docker-compose.yml     # Definition of the 3 services
```

---

### 5. Production deployment (OVH, no SSH)

The site is live at https://poneyclub.sarah-casabianca.fr.

The OVH hosting plan used **has no SSH access** (no terminal on the server). Files are uploaded over **SFTP** (encrypted transfer) and the database is managed with OVH's phpMyAdmin. `composer` and `php bin/console` cannot be run on the server, so everything that needs them is prepared on the computer and then uploaded.

The hosting is set to PHP 8.3, like the local environment. The project requires `php >= 8.2`.

#### Approach

- The project (`C:\poney-club-bazas`) remains the only place where code is written.
- For each deployment, a **production copy** is prepared in a separate folder, outside Git (`C:\poney-club-bazas-prod`). This copy is what gets uploaded to the server.
- For a major update, the new version is uploaded to a **new folder** on the server, then the subdomain is switched to it. The previous version stays available for a rollback.

#### Tools

- **SFTP**: to be enabled in the OVH customer area (Hosting → **FTP - SSH** tab → user → Edit → "FTP and SFTP" protocols). The server, user and home directory path are shown in the same tab.
- **VS Code + SFTP extension** (Natizyskunk) to upload files. Configuration in `.vscode/sftp.json` of the production copy:
  ```json
  {
    "name": "OVH prod",
    "host": "ftp.clusterXXX.hosting.ovh.net",
    "protocol": "sftp",
    "port": 22,
    "username": "FTP_LOGIN",
    "remotePath": "/HOME_PATH/poneyclub-v2",
    "uploadOnSave": false,
    "ignore": [".vscode"]
  }
  ```
  The password is not written in this file: the extension asks for it when connecting.
- **Windows `sftp` command** (built-in OpenSSH client) for backups and small operations (`ls`, `get -r`, `put -r`, `mkdir`).

On the first connection, `sftp` shows the server fingerprint and asks for confirmation: answer `yes`. If a "REMOTE HOST IDENTIFICATION HAS CHANGED" warning ever appears, do not continue.

#### Production configuration

Write these in the `.env.local` file of the production copy (and therefore of the server), never in Git:

| Variable | Value |
|---|---|
| `APP_ENV` | `prod` |
| `APP_DEBUG` | `0` |
| `APP_SECRET` | unique random string, specific to production |
| `DATABASE_URL` | `mysql://USER:PASSWORD@SERVER:3306/DB_NAME?serverVersion=8.0&charset=utf8mb4`, with the details from the **Databases** tab of the OVH customer area (`serverVersion` = MySQL version shown by OVH) |
| `MAILER_DSN` | Mailtrap DSN (sandbox for the demonstration) |
| `CONTACT_FROM` | sender address of the contact form messages |
| `CONTACT_TO` | address that receives the contact form messages |

Generate a secret (from `C:\poney-club-bazas`, containers running):

```powershell
docker compose exec app php -r "echo bin2hex(random_bytes(16));"
```

Special characters in a password placed in `DATABASE_URL` or `MAILER_DSN` must be encoded (`@` → `%40`, `:` → `%3A`, `/` → `%2F`, `#` → `%23`).

> **Real e-mail delivery**: the Mailtrap sandbox captures messages without delivering them. For real use, switch to Mailtrap Email Sending (domain verified with SPF/DKIM DNS records) or the SMTP server of a mailbox on the domain. `CONTACT_FROM` must then be an address on that domain.

#### Preparing the production copy (on the computer)

1. **Commit** the current work in the project, so the copy matches an identifiable version.
2. **Copy the content** of `C:\poney-club-bazas\symfony` (not the folder itself) into `C:\poney-club-bazas-prod`, hidden files included (`.env`, `.htaccess`...). `composer.json`, `public/`, `src/`... must sit directly at the root of the copy.
3. **Delete** from the copy: `var/`, `tests/`, `.phpunit.cache/`, `phpunit.dist.xml`, `.env.test`, `.git/`, the development `.env.local` and `vendor/`.
4. **Create** the empty folders `var/`, `public/uploads/blog/` and `public/images/horses/uploads/`.
5. **Install the production dependencies** in the copy, with a temporary Composer container:
   ```powershell
   docker run --rm -v C:\poney-club-bazas-prod:/app -w /app composer:2 install --no-dev --optimize-autoloader --no-scripts
   ```
   - `--no-dev`: without the development tools (PHPUnit, Maker, profiler);
   - `--optimize-autoloader`: faster class loading;
   - `--no-scripts`: does not run the automatic Symfony commands, which need the database and the production configuration.

   The `vendor/` folder of the development project is not changed.
6. **Create the production `.env.local`** in the copy (see the table above). Check that no example value is left (`USER`, `PASSWORD`, `USERNAME`...).

#### First deployment

1. **Database**: create a MySQL database in the OVH customer area (**Databases** tab) and copy its details into `DATABASE_URL`.
2. **Upload**: open `C:\poney-club-bazas-prod` in VS Code, right-click in the file tree → **Upload Folder**. Follow the progress in the Output panel (`Ctrl+Shift+U` → `sftp`). The upload takes several minutes (about 5,000 files, mostly in `vendor/`).
3. **Check the upload** with `sftp`: `ls -a poneyclub-v2` must show `.env.local`, `var`, `vendor`... and `ls -a poneyclub-v2/public` must show `.htaccess` and `index.php`. Create any missing empty folder with `mkdir`.
4. **Tables**: export the local database from phpMyAdmin (http://localhost:8081, "Export" tab, SQL format), then import it in OVH's phpMyAdmin ("Import" tab). **Do not import the demo data** if it must not appear in production.
5. **Administrator account**: since `app:admin:create` cannot run on the server, generate the hashed password locally:
   ```powershell
   docker compose exec app php bin/console security:hash-password
   ```
   then insert or edit the row in the `admin` table of the OVH database (columns `email`, `password`, `pseudo`) with phpMyAdmin.
6. **Domain**: in the OVH customer area, **Multisite** tab, add the subdomain with `poneyclub-v2/public` as its root folder. Enable the SSL certificate (HTTPS).
7. **Check**: see "Tests after deployment".

#### Major update (complete new version)

This is the procedure used to move from `poneyclub` to `poneyclub-v2`.

1. **Back up** what is online:
   - the production database: OVH's phpMyAdmin → Export → SQL;
   - the files that only exist on the server: the production `.env.local` and the images uploaded from the online administration (`public/uploads/`, `public/images/horses/uploads/`). Everything else (code, `vendor/`, cache) can be rebuilt from the repository.
   ```
   sftp FTP_LOGIN@ftp.clusterXXX.hosting.ovh.net
   lmkdir C:\sauvegarde-ovh
   lcd C:\sauvegarde-ovh
   get OLD_FOLDER/.env.local
   get -r OLD_FOLDER/public/uploads
   get -r OLD_FOLDER/public/images
   bye
   ```
   (`lcd`, `lmkdir`, `lpwd` act on the computer; `cd`, `ls`, `mkdir` on the server.)
2. **Prepare the production copy** (see above). For `DATABASE_URL`, reuse the line from the backed-up `.env.local`.
3. **Upload** the copy to a **new folder** on the server (for example `poneyclub-v2`), next to the old one.
4. **Copy back the images** uploaded from the online administration, otherwise the database points to missing files:
   ```
   lcd C:\sauvegarde-ovh
   put -r uploads NEW_FOLDER/public
   put -r images/horses/uploads NEW_FOLDER/public/images/horses
   ```
5. **Check the database structure**: in OVH's phpMyAdmin, the `doctrine_migration_versions` table must list every migration of the `migrations/` folder. If some are missing, run the SQL of the missing migrations (`up()` method) in the SQL tab, after the backup. Production data is kept.
6. **Switch**: **Multisite** tab → subdomain → Edit → root folder `NEW_FOLDER/public`. The change can take a few minutes.
7. **Test** (see below).
8. **Rollback** if something goes wrong: set the old root folder back in Multisite (and re-import the SQL backup if the database was changed). Delete the old folder a few days later, once the new version is validated.

#### Small update (a few files)

1. **Back up** the production database if the change affects it.
2. Upload only the modified files (VS Code: right-click the file → **Upload File**).
3. If the database structure changed, run the SQL of the new migrations in OVH's phpMyAdmin.
4. Empty the content of `var/cache/` on the server: in production, the configuration and Twig templates are cached.

Never upload the whole copy over the live version with a sync that deletes missing files: the images added from the online administration and the server's `.env.local` would be erased.

**Never load the fixtures in production**: they erase the database.

#### Tests after deployment

Run the tests in a private browsing window.

1. Home page over HTTPS, with the logo and banners.
2. Public pages: horses, prices, blog (one article), contact, legal notice. Photos must be displayed.
3. `/_profiler` returns a 404 error (proof that the site runs in `prod`).
4. Login at `/admin`.
5. Adding a photo to a horse from the administration (write permission test), then deleting it.
6. Sending a message from the contact form: green confirmation message, message received in Mailtrap.
7. Comment and "like" on an article, then deletion of the comment from the administration.

#### Diagnosing errors in production

In `prod`, Symfony does not show error details. To read them: OVH customer area → hosting → **Logs** tab → **HTTP error logs** (live view, to open before reproducing the error).

The contact form logs the technical cause of a sending failure with `error_log()` (`Contact mailer error: ...` line in these logs), while showing a simple message to the visitor.

#### Server checklist

- The web root points to `public/`. Source code, configuration, migrations, `vendor/` and `.env` files are not reachable from the web.
- Write permission on `var/`, `public/uploads/` and `public/images/horses/uploads/`. On OVH shared hosting, PHP runs as the FTP user, so these folders are normally writable. Otherwise: `chmod 755` from `sftp`.
- HTTPS enabled.
- `APP_ENV=prod` and `APP_DEBUG=0`: the profiler and detailed error pages are disabled.
- No `.git` folder, `tests/` folder or development `.env.local` on the server.

---

### 6. Security

- Passwords are hashed (Symfony `password_hashers`), never stored in clear text.
- CSRF protection on the login form and on edit and delete actions.
- `/admin` is protected by `access_control` (`ROLE_ADMIN`).
- Parameterized SQL queries through Doctrine (protection against SQL injection).
- Twig automatic escaping (protection against XSS).
- No secret in the repository: `.env`, `.env.local` and production credentials stay out of Git. The production copy is kept outside the repository.
- Encrypted file transfers (SFTP), server fingerprint verification.
- Technical errors are written to the logs, a generic message is shown to the visitor.
- Backups of the database and upload folders before each deployment.
- Weekly watch: `composer audit` to detect vulnerable dependencies.

---

### 7. Troubleshooting

#### Local

| Message | Cause | Solution |
|---|---|---|
| `Conflict. The container name "/poneyclub_db" is already in use` | Old containers of the project still exist | `docker rm -f poneyclub_app poneyclub_db poneyclub_pma`, then run `docker compose up -d --build` again |
| `Unable to read the "/var/www/html/.env" environment file` | The `symfony/.env` file is missing | Get it back from Git (`git pull`) or recreate it, see the note below |
| `port is already allocated` (8080, 8081 or 3307) | Another program uses the port | Stop the other program, or change the port in `docker-compose.yml` |
| Blank page or 500 error after startup | Dependencies not installed | `docker compose exec app composer install` |
| Database connection error | Wrong `DATABASE_URL` | Check that the host is `database` and that the credentials match the `.env` file |
| `You have requested a non-existent parameter "..."` | Outdated configuration cache | `docker compose exec app php bin/console cache:clear` |
| No debug toolbar, 500 errors without details, config changes ignored | The site runs in `prod` although `APP_ENV=dev` | Check that `public/index.php` builds the kernel with `$context['APP_ENV']` (not a hard-coded `'prod'`), then clear the cache |
| `no configuration file provided: not found` | `docker compose` command run outside the project folder | Go to `C:\poney-club-bazas` |
| `tail: cannot open 'var/log/dev.log'` | No Monolog in the project | Read errors with `docker compose logs app --tail 40` |
| The contact form says "Merci de réessayer plus tard" | Sending to the SMTP server failed | Check `MAILER_DSN` (Mailtrap credentials), then read the `Contact mailer error` line in `docker compose logs app` |

#### Deployment

| Message | Cause | Solution |
|---|---|---|
| `sftp`: `Connection closed` right after connecting | SFTP not enabled for the user, or password rejected | Enable "FTP and SFTP" in the FTP - SSH tab, check the FTP password (different from the OVH account and database passwords) |
| `Composer could not find a composer.json file in /app` | The `symfony` folder was copied instead of its content | Move the content of `symfony/` up to the root of the production copy |
| `getaddrinfo for ... failed: Name or service not known` | Example value left in `DATABASE_URL` | Set the real OVH MySQL server (`xxxxx.mysql.db`), upload `.env.local` again, empty `var/cache/` |
| `No route found for "GET /uploads/..."` | Administration images not copied back after the switch | Copy back `public/uploads/` and `public/images/horses/uploads/` from the backup |
| 500 error everywhere after the switch | Wrong or missing `.env.local` | Read the OVH HTTP error logs, fix `.env.local`, empty `var/cache/` |
| Home page OK but 404 on other pages | `public/.htaccess` missing | Check with `ls -a` and upload it again |
| Old site still displayed | Multisite change not applied yet | Wait a few minutes, reload in a private window |

> **Note about `symfony/.env`**: this file only holds default values with no secret. It must be versioned. The root `.gitignore` must therefore ignore `/.env` (root only) and not `.env`, otherwise Git also ignores `symfony/.env`.
