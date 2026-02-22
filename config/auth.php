<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Authentication
    |--------------------------------------------------------------------------
    | Menentukan guard dan password broker default yang digunakan aplikasi.
    */
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    | Guard menentukan bagaimana user diotentikasi.
    | "driver" menentukan metode (misal: session, token, dll),
    | sedangkan "provider" menentukan sumber data user-nya.
    */
    'guards' => [
        // Guard utama untuk user biasa
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        // Guard tambahan untuk admin
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    | Provider menjelaskan bagaimana user diambil dari database.
    | Biasanya menggunakan Eloquent Model (App\Models\User, App\Models\Admin, dll).
    */
    'providers' => [
        // Provider untuk user biasa
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        // Provider untuk admin
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Reset Password Configuration
    |--------------------------------------------------------------------------
    | Menentukan pengaturan reset password (token, waktu kadaluarsa, dsb)
    | untuk masing-masing provider user.
    */
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,     // token berlaku 60 menit
            'throttle' => 60,   // user bisa minta token reset tiap 60 detik
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    | Durasi (dalam detik) sebelum pengguna harus konfirmasi ulang password.
    | Default: 3 jam (10800 detik).
    */
    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
