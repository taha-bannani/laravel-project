<?php
// config/auth.php

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'administrateur' => [
            'driver' => 'session',
            'provider' => 'administrateurs',
        ],

        'professeur' => [
            'driver' => 'session',
            'provider' => 'professeurs',
        ],

        'etudiant' => [
            'driver' => 'session',
            'provider' => 'etudiants',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'administrateurs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Administrateur::class,
        ],

        'professeurs' => [
            'driver' => 'eloquent',
            'model' => App\Models\Professeur::class,
        ],

        'etudiants' => [
            'driver' => 'eloquent',
            'model' => App\Models\Etudiant::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];