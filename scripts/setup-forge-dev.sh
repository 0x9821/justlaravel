#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
test -f artisan || { echo "Copy the overlay into your Laravel project first."; exit 1; }
composer require laravel/boost --dev
php artisan boost:install
npm install --save-dev typescript esbuild terser
node scripts/build-forge.mjs
