<?php

use App\Models\Customer;
use App\Models\Employee;

return [

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        // Login for customers: session based, using the "customers" provider below.
        'customer' => [
            'driver' => 'session',
            'provider' => 'customers',
        ],
        // Login for employees: separate from customers.
        'employee' => [
            'driver' => 'session',
            'provider' => 'employees',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],
        // Where customer accounts come from: the Customer model.
        'customers' => [
            'driver' => 'eloquent',
            'model' => Customer::class,
        ],
        // Where employee accounts come from: the Employee model.
        'employees' => [
            'driver' => 'eloquent',
            'model' => Employee::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
