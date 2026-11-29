# Poney Club de Bazas

Web application built with **Symfony 7.4**, **PHP 8.3** for local
development, **Doctrine ORM**, **MySQL 8.4**, **Twig**, and **Bootstrap
5.3**. The project includes a public-facing website and a protected
administration area.

## 1. Requirements

- Docker Desktop with Docker Compose
- Git (optional, but recommended for version control)
- A modern web browser

The PHP application runs inside an Apache container. You do not need to
install PHP or MySQL directly on Windows to run the Docker development
environment.

## 2. Initial configuration

From the project root directory (`poney-club-env`):

1.  Copy `.env.example` to `.env`.
2.  Inside the `symfony/` directory, copy `.env.local.example` to
    `.env.local`.
3.  Keep the database host set to `database` and the internal port set
    to `3306` in `DATABASE_URL`. This is the Docker service name, not
    `localhost`.
4.  The credentials in the example files are for local development only.
    Do not reuse them in production.
5.  To send emails from the contact form, replace `MAILER_DSN` in
    `symfony/.env.local` with the SMTP settings provided by your email
    provider. Never commit or publish those credentials.

Local environment files such as `.env`, `.env.local`, and other
machine-specific variants must not be committed to Git.

## 3. Start the project without deleting data

Open PowerShell in the project root (`poney-club-env`) and run:

```powershell
docker compose up -d --build
docker compose ps
```

Local URLs:

- Website: <http://localhost:8080>
- phpMyAdmin: <http://localhost:8081>
- MySQL from Windows: `127.0.0.1:3307`

From the Symfony container, MySQL is available at `database:3306`.

On a **new, empty database only**, run the Doctrine migrations and load
the demonstration data:

```powershell
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

**Warning:** `doctrine:fixtures:load` purges the data in the target
database by default before loading the fixtures. Only run it against a
new development database, or after backing up any data you want to keep.

To create an administrator account:

```powershell
docker compose exec app php bin/console app:admin:create
```

Follow the prompts displayed by the command. Do not use development or
demonstration credentials in production.

## 4. Useful commands

Open a shell in the PHP container:

```powershell
docker compose exec app bash
```

From inside the container, in `/var/www/html`:

```bash
composer install
php bin/console about
php bin/console doctrine:migrations:status
php bin/console doctrine:migrations:migrate
php bin/console cache:clear
```

Run the automated tests:

```powershell
docker compose exec app php bin/phpunit --configuration phpunit.dist.xml
```

The tests use the `test` environment and the `poneyclub_test` database,
which is separate from the local `poneyclub` database.

## 5. Docker services

Service Purpose Local port

---

`app` Apache and PHP 8.3 8080
`database` MySQL 8.4 3307
`phpmyadmin` Database administration 8081

The database files are stored in the Docker volume `db_data`.

Container management commands:

```powershell
docker compose stop
docker compose start
docker compose down
```

**Warning:** `docker compose down --volumes` (or
`docker compose down -v`) also deletes the database volume and all local
database data. Use it only when you intentionally want to remove that
data.

## 6. Main features

### Public website

- Home page and club presentation
- Horse and pony directory
- Pricing information
- Blog and article pages
- Article like system
- Contact form

### Administration area

- Administrator authentication
- Dashboard
- Horse management
- Pricing and category management
- Article management and comment moderation
- Website customization (colours, images, and contact details)
- Management of the season displayed on the pricing page

## 7. Project structure

```text
poney-club-env/
├── docker/
│   └── php/                  # PHP image and Apache configuration
├── symfony/
│   ├── config/               # Symfony configuration
│   ├── migrations/           # Doctrine migrations
│   ├── public/               # Web entry point and public assets
│   ├── src/                  # Controllers, entities, repositories, forms
│   ├── templates/             # Twig templates
│   └── .env.local            # Local configuration (not versioned)
├── .env                      # Docker Compose environment variables
├── .env.example              # Example Docker configuration
└── docker-compose.yml         # Docker services definition
```

## 8. Production hosting (OVH)

The application is deployed on OVH and is available at:

<https://poneyclub.sarah-casabianca.fr>

The production hosting environment uses PHP 8.2, while the local Docker
development environment uses PHP 8.3. Symfony 7.4 supports PHP 8.2 and
later, but Composer dependencies must also be compatible with the PHP
version used on the server.

Production configuration must use:

- `APP_ENV=prod`
- `APP_DEBUG=0`
- A unique, securely generated `APP_SECRET`
- Production-specific `DATABASE_URL` and `MAILER_DSN` values
- A dedicated production database and database user
- HTTPS for the website
- Dependencies installed without development packages, for example
  with `composer install --no-dev --optimize-autoloader`
- Database migrations applied only after a database backup
- Appropriate write permissions for `var/` and `public/uploads/`

The web server's document root must point to the Symfony `public/`
directory. Application source files, configuration, migrations, vendor
files, and environment files must not be directly exposed to the web.

Keep production credentials and secrets on the server. Do not commit
them to Git or copy local development credentials into the production
environment. Back up both the production database and uploaded files
regularly.

## 9. Security notes

Before making changes to the production environment:

- Use strong, unique passwords.
- Store secrets in secure server-side environment configuration.
- Keep HTTPS enabled.
- Disable debug mode (`APP_ENV=prod` and `APP_DEBUG=0`).
- Configure a real SMTP service and verify the sender address.
- Maintain backups of the database and uploaded files.
- Never deploy local `.env` files, credentials, or development-only
  files.
- Do not run destructive fixture-loading or Docker volume-removal
  commands against production data.
