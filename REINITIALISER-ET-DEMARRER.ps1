$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot

Write-Host "Poney Club de Bazas - reinitialisation de l'environnement local" -ForegroundColor Cyan
Write-Host "ATTENTION : cette operation supprime le volume MySQL Docker de CE projet et toutes les donnees qu'il contient." -ForegroundColor Yellow
$confirmation = Read-Host "Pour continuer, tapez OUI"
if ($confirmation -ne "OUI") {
    Write-Host "Operation annulee. Aucune donnee n'a ete supprimee." -ForegroundColor Yellow
    exit 0
}

Write-Host "Arret des conteneurs et suppression du volume de base de donnees..." -ForegroundColor Cyan
docker compose down --volumes --remove-orphans
if ($LASTEXITCODE -ne 0) { throw "Echec de docker compose down." }

Write-Host "Construction et demarrage des services..." -ForegroundColor Cyan
docker compose up -d --build
if ($LASTEXITCODE -ne 0) { throw "Echec du demarrage Docker." }

Write-Host "Attente du demarrage de MySQL..." -ForegroundColor Cyan
$ready = $false
for ($i = 0; $i -lt 60; $i++) {
    docker compose exec -T database mysqladmin ping -h 127.0.0.1 -uroot -proot_dev --silent *> $null
    if ($LASTEXITCODE -eq 0) { $ready = $true; break }
    Start-Sleep -Seconds 3
}
if (-not $ready) { throw "MySQL n'a pas demarre dans le delai prevu. Consultez: docker compose logs database" }

Write-Host "Application des migrations Doctrine..." -ForegroundColor Cyan
docker compose exec -T app php bin/console doctrine:migrations:migrate --no-interaction
if ($LASTEXITCODE -ne 0) { throw "Echec des migrations Doctrine." }

Write-Host "Chargement des donnees de demonstration..." -ForegroundColor Cyan
docker compose exec -T app php bin/console doctrine:fixtures:load --no-interaction
if ($LASTEXITCODE -ne 0) { throw "Echec du chargement des fixtures." }

Write-Host "Nettoyage du cache Symfony..." -ForegroundColor Cyan
docker compose exec -T app php bin/console cache:clear
if ($LASTEXITCODE -ne 0) { throw "Echec du nettoyage du cache." }

Write-Host "Termine !" -ForegroundColor Green
Write-Host "Site : http://localhost:8080"
Write-Host "phpMyAdmin : http://localhost:8081 (utilisateur root, mot de passe root_dev)"
Write-Host "Base : poneyclub (utilisateur poneyclub, mot de passe poneyclub_dev)"
Write-Host "Pour creer votre compte administrateur : docker compose exec app php bin/console app:admin:create"
