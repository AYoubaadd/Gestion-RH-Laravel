<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'entreprises',
        ],

        'employees' => [  // Added employees guard
            'driver' => 'session',
            'provider' => 'employees',
        ],

        'api' => [
            'driver' => 'token',
            'provider' => 'entreprises',
            'hash' => false,
        ],

        'employees-api' => [  // API guard for employees
            'driver' => 'token',
            'provider' => 'employees',
            'hash' => false,
        ],
    ],

    'providers' => [
        'entreprises' => [
            'driver' => 'eloquent',
            'model' => App\Models\Entreprises::class,
        ],

        'employees' => [  // Added employees provider
            'driver' => 'eloquent',
            'model' => App\Models\Employee::class,
        ],
    ],

    'passwords' => [
        'entreprises' => [
            'provider' => 'entreprises',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],

        'employees' => [  // Added employees password reset
            'provider' => 'employees',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
