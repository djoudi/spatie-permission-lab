#!/usr/bin/env bash
set -euo pipefail
ROOT=$(cd -- "$(dirname -- "$0")" && pwd)
TARGET=${1:-gestock-spatie}
[[ ! -e "$TARGET" ]] || { echo 'Destination existante'; exit 1; }
composer create-project laravel/laravel "$TARGET" '^13.0'
cp -R "$ROOT/overlay/." "$TARGET/"
cd "$TARGET"
composer require spatie/laravel-permission
php artisan vendor:publish --provider='Spatie\Permission\PermissionServiceProvider'
php artisan optimize:clear
php artisan route:list
echo 'Configurer .env, puis php artisan migrate --seed et php artisan serve'
