<?php

$isProduction = (getenv('APP_ENV') === 'production');

return [
    'app' => [
        'name' => 'TicketFlow',
        'version' => '1.0.0',
        'env' => $isProduction ? 'production' : 'development'
    ],
    'storage' => [
        'users' => __DIR__ . '/../storage/users.json',
        'tickets' => __DIR__ . '/../storage/tickets.json',
        'session' => __DIR__ . '/../storage/sessions/'
    ],
    'security' => [
        'session_lifetime' => 3600
    ]
];