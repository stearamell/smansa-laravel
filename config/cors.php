<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    | Mengizinkan website GitHub Pages mengakses API Laravel
    | Ganti 'username' dengan GitHub username Anda yang sebenarnya
    */

    'paths' => ['api/*', 'api/public/*'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],

    'allowed_origins' => [
        // Lokal
        'http://localhost',
        'http://127.0.0.1',
        'http://localhost:5500',   // Live Server VS Code
        'http://127.0.0.1:5500',
        // GitHub Pages — ganti 'username' dengan akun GitHub Anda
        'https://username.github.io',
        // Wildcard untuk semua subdomain github.io (uncomment jika perlu)
        // '*',
    ],

    'allowed_origins_patterns' => [
        // Izinkan semua GitHub Pages (pattern)
        '#^https://[a-z0-9\-]+\.github\.io$#',
    ],

    'allowed_headers' => ['Content-Type', 'X-Requested-With', 'Authorization', 'Accept'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
