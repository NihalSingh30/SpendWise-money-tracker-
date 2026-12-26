<?php

return [

    // Akun admin pertama, dibuat oleh AdminSeeder. Isinya diatur di .env.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin SpendWise'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
