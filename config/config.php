<?php

/**
 * Simple app configuration.
 * Edit values directly here.
 */
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'posts_api',
        'user' => 'root',
        'pass' => 'root',
    ],
    'jwt' => [
        'secret' => 'test#$%&*()_+',
        'expiry' => 3600,
    ],
];
