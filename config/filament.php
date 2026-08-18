<?php

return [
    'broadcasting' => [
        'echo' => [
            'broadcaster' => 'reverb',
            'key' => env('VITE_REVERB_APP_KEY'),
            'wsHost' => env('VITE_REVERB_HOST', 'localhost'),
            'wsPort' => (int) env('VITE_REVERB_PORT', 8080),
            'wssPort' => (int) env('VITE_REVERB_PORT', 443),
            'authEndpoint' => '/broadcasting/auth',
            'disableStats' => true,
            'encrypted' => env('VITE_REVERB_SCHEME', 'http') === 'https',
            'forceTLS' => env('VITE_REVERB_SCHEME', 'http') === 'https',
            'enabledTransports' => ['ws', 'wss'],
        ],
    ],
];
