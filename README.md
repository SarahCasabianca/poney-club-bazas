# Poney Club de Bazas

Application web réalisée avec Symfony 7.4, PHP 8.3 en développement, Doctrine ORM, MySQL 8.4, Twig et Bootstrap 5.3. Le projet comprend un site public et une interface d’administration protégée.

## 1. Prérequis

- Docker Desktop avec Docker Compose
- Git (facultatif, mais recommandé pour le suivi du code)
- Un navigateur web récent

L’application PHP est exécutée dans un conteneur Apache. Il n’est donc pas nécessaire d’installer PHP ou MySQL directement sur Windows pour lancer l’environnement Docker.

## 2. Configuration initiale

À la racine du projet, dans le dossier `poney-club-env` :

1. Copier `.env.example` vers `.env`.
2. Dans `symfony/`, copier `.env.local.example` vers `.env.local`.
3. Conserver l’hôte `database` et le port interne `3306` dans `DATABASE_URL` : c’est le nom du service Docker, pas `localhost`.
4. Les identifiants présents dans les exemples sont réservés au développement local. Ne pas les réutiliser en production.
5. Pour envoyer réellement les e-mails du formulaire de contact, remplacer `MAILER_DSN` dans `symfony/.env.local` par les paramètres SMTP personnels du fournisseur choisi. Ne jamais publier ces paramètres.

Les fichiers `.env`, `.env.local` et leurs variantes locales ne doivent pas être ajoutés à Git.

## 3. Démarrer le projet sans supprimer les données

Depuis PowerShell, à la racine `poney-club-env` :

```powershell
docker compose up -d --build
docker compose ps
```

Adresses locales :

- Site : http://localhost:8080
- phpMyAdmin : http://localhost:8081
- MySQL depuis Windows : `127.0.0.1:3307`

Depuis le conteneur Symfony, la base est accessible à l’adresse `database:3306`.

Sur une base neuve uniquement, appliquer les migrations et charger les données de démonstration :

```powershell
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

La commande `doctrine:fixtures:load` remplace les données de la base ciblée. Ne l’exécuter que sur une base de développement neuve ou après avoir sauvegardé les données à conserver.

Pour créer un compte administrateur :

```powershell
docker compose exec app php bin/console app:admin:create
```

Suivre les indications affichées par la commande. Ne pas réutiliser les identifiants de démonstration en production.

## 4. Réinitialisation complète (opération destructive)

Le script `REINITIALISER-ET-DEMARRER.ps1` est réservé à une remise à zéro volontaire de l’environnement local. Il exécute `docker compose down --volumes` et supprime donc le volume MySQL Docker de ce projet ainsi que toutes les données qu’il contient.

Ne pas utiliser ce script pour un simple démarrage, ni si la base contient des données à conserver. Il demande une confirmation explicite (`OUI`) avant de poursuivre.

Pour l’utiliser volontairement :

```powershell
powershell -ExecutionPolicy Bypass -File .\REINITIALISER-ET-DEMARRER.ps1
```

## 5. Commandes utiles

Ouvrir un terminal dans le conteneur PHP :

```powershell
docker compose exec app bash
```

Depuis le conteneur, dans `/var/www/html` :

```bash
composer install
php bin/console about
php bin/console doctrine:migrations:status
php bin/console doctrine:migrations:migrate
php bin/console cache:clear
```

Pour lancer les tests automatisés :

```powershell
docker compose exec app php bin/phpunit --configuration phpunit.dist.xml
```

Les tests utilisent l’environnement `test` et la base `poneyclub_test`, distincte de la base locale `poneyclub`.

## 6. Services Docker

| Service | Rôle | Port local |
|---|---|---:|
| `app` | Apache et PHP 8.3 | 8080 |
| `database` | MySQL 8.4 | 3307 |
| `phpmyadmin` | Administration de la base | 8081 |

La base de données est conservée dans le volume Docker `db_data`.

Commandes de gestion :

```powershell
docker compose stop
docker compose start
docker compose down
```

Attention : `docker compose down -v` supprime également le volume de la base de données et donc les données locales.

## 7. Fonctionnalités principales

### Site public

- Accueil et présentation du club
- Présentation de la cavalerie
- Consultation des tarifs
- Blog et consultation des articles
- Système de likes sur les articles
- Formulaire de contact

### Administration

- Authentification administrateur
- Tableau de bord
- Gestion des chevaux
- Gestion des tarifs et des catégories
- Gestion des articles et modération des commentaires
- Personnalisation de certains éléments du site (couleurs, images et coordonnées)
- Modification de la saison affichée sur la page des tarifs

## 8. Structure du projet

```text
poney-club-env/
├── docker/
│   └── php/                 # Image PHP et configuration Apache
├── symfony/
│   ├── config/              # Configuration Symfony
│   ├── migrations/          # Migrations de base de données
│   ├── public/              # Point d’entrée et fichiers publics
│   ├── src/                 # Contrôleurs, entités, repositories, formulaires
│   ├── templates/           # Templates Twig
│   └── .env.local           # Configuration locale non versionnée
├── .env                     # Variables utilisées par Docker Compose
├── .env.example             # Exemple de configuration Docker
└── docker-compose.yml       # Définition des services Docker
```

## 9. Préparation à l’hébergement OVH

La cible prévue est le sous-domaine `poneyclub.sarah-casabianca.fr`, servi directement depuis la racine web Symfony `symfony/public/` (et non depuis la racine du dépôt). L’environnement local Docker reste indépendant de l’hébergement.

Paramètres prévus :

- Hébergement OVH Perso avec PHP 8.2 ;
- Symfony 7.4 ;
- `APP_ENV=prod` et `APP_DEBUG=0` ;
- `APP_SECRET`, `DATABASE_URL` et `MAILER_DSN` fournis par des variables d’environnement sécurisées ;
- base MySQL et utilisateur dédiés à l’application ;
- HTTPS activé pour le sous-domaine ;
- dépendances installées sans les dépendances de développement (`composer install --no-dev --optimize-autoloader`) ;
- migrations appliquées après sauvegarde de la base ;
- dossiers `var/` et `public/uploads/` accessibles en écriture par l’application selon les besoins.

Le `DocumentRoot` du sous-domaine doit pointer vers `symfony/public/`. Ne pas exposer les dossiers `src/`, `config/`, `migrations/`, `vendor/` ou les fichiers `.env` directement sur le web.

La procédure opérationnelle de déploiement sera finalisée après vérification des fonctions réellement disponibles sur l’offre OVH (SSH, Composer, version MySQL, racine web et gestion des variables d’environnement). Aucun script de déploiement automatique n’est inclus à ce stade.

## 10. Sécurité

Avant la mise en production :

- définir des mots de passe robustes et uniques ;
- fournir les secrets via des variables d’environnement sécurisées ;
- configurer HTTPS et les en-têtes HTTP de sécurité ;
- désactiver le mode debug (`APP_ENV=prod`, `APP_DEBUG=0`) ;
- configurer un serveur SMTP réel et vérifier l’adresse d’expédition ;
- mettre en place des sauvegardes de la base de données et des fichiers téléversés ;
- ne jamais déployer les fichiers `.env`, `.env.local`, les identifiants ou les dossiers de développement.
