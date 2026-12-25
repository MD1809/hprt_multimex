# Bootstrap WordPress via Docker + WP-CLI for HPRT Việt Nam
$ErrorActionPreference = "Continue"
Set-Location (Split-Path -Parent $PSScriptRoot)

Write-Host "1. Starting MariaDB and WordPress containers..." -ForegroundColor Cyan
docker compose up -d db wordpress

Write-Host "2. Waiting for WordPress files & database readiness..." -ForegroundColor Cyan
for ($i = 0; $i -lt 30; $i++) {
    $ready = docker compose run --rm wpcli wp db check 2>&1
    if ($LASTEXITCODE -eq 0) { break }
    Start-Sleep -Seconds 3
}

$installed = docker compose run --rm wpcli wp core is-installed 2>&1
if ($LASTEXITCODE -ne 0) {
    Write-Host "3. Installing WordPress core (vi)..." -ForegroundColor Cyan
    docker compose run --rm wpcli wp core install `
        --url="http://localhost:8088" `
        --title="HPRT Việt Nam – Phân phối bởi Multimex" `
        --admin_user="admin" `
        --admin_password="Multimex@2026" `
        --admin_email="info@multimex.com.vn" `
        --skip-email
    docker compose run --rm wpcli wp language core install vi
    docker compose run --rm wpcli wp site switch-language vi
} else {
    Write-Host "3. WordPress already installed." -ForegroundColor Green
}

Write-Host "4. Updating WP core if needed, installing Elementor & ACF, activating HPRT theme + plugin..." -ForegroundColor Cyan
docker compose run --rm wpcli wp core update --quiet
docker compose run --rm wpcli wp plugin install elementor advanced-custom-fields --activate
docker compose run --rm wpcli wp plugin activate vnhprt-core
docker compose run --rm wpcli wp theme activate vnhprt-ui

Write-Host "5. Importing 149 HPRT products, categories, images & Vietnam pages..." -ForegroundColor Cyan
docker compose run --rm wpcli wp eval-file /var/www/html/hprt-scripts/wp-import.php

Write-Host "=== DONE! Open http://localhost:8088/ ===" -ForegroundColor Green
