param([string]$Target = 'gestock-spatie')
$ErrorActionPreference = 'Stop'
function Check { if ($LASTEXITCODE -ne 0) { throw 'Commande échouée' } }
if (Test-Path $Target) { throw 'Destination existante' }
composer create-project laravel/laravel $Target '^13.0'; Check
Get-ChildItem (Join-Path $PSScriptRoot 'overlay') | Copy-Item -Destination $Target -Recurse -Force
Push-Location $Target
try {
 composer require spatie/laravel-permission; Check
 php artisan vendor:publish --provider='Spatie\Permission\PermissionServiceProvider'; Check
 php artisan optimize:clear; Check
 php artisan route:list; Check
} finally { Pop-Location }
