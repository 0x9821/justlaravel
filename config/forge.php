<?php

return [
    'name' => env('APP_NAME', 'ForgeCMS'),
    'admin_user' => env('FORGE_ADMIN_USER', 'admin'),
    'admin_hash' => env('FORGE_ADMIN_PASSWORD_HASH'),
    'modules' => json_decode(file_get_contents(storage_path('app/forge-modules.json')), true, 512, JSON_THROW_ON_ERROR),
];
