<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Would you like the install button to appear on all pages?
      Set true/false
    |--------------------------------------------------------------------------
    */

    'install-button' => true,

    /*
    |--------------------------------------------------------------------------
    | PWA Manifest Configuration
    |--------------------------------------------------------------------------
    |  php artisan erag:update-manifest
    */

    'manifest' => [
        'id' => '/',
        'name' => 'UCC IT Department App',
        'short_name' => 'UCC IT',
        'background_color' => '#ffffff',
        'display' => 'fullscreen',
        'description' => 'Progressive Web App for the UCC IT Department',
        'theme_color' => '#0d6efd',
        'icons' => [
    [
        'src' => '/images/icon1.png',
        'sizes' => '192x192',
        'type' => 'image/png',
    ],
    [
        'src' => '/images/icon2.png',
        'sizes' => '512x512',
        'type' => 'image/png',
    ],
],
    ],

    /*
    |--------------------------------------------------------------------------
    | Debug Configuration
    |--------------------------------------------------------------------------
    | Toggles the application's debug mode based on the environment variable
    */

    'debug' => env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Livewire Integration
    |--------------------------------------------------------------------------
    | Set to true if you're using Livewire in your application to enable
    | Livewire-specific PWA optimizations or features.
    */

    'livewire-app' => false,
];
