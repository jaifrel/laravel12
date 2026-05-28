<?php

use App\Models\User;
use App\Models\Cliente;
use App\Models\Riders;

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'users',
        ],
    'rider' => [
        'driver'   => 'sanctum',
        'provider' => 'riders',
    ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model'  => App\Models\User::class,
        ],
        'clientes' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Cliente::class,
        ],
        'riders' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Riders::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
