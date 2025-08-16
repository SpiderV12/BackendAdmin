<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie','admin/*' ,'*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'], // هنا تحدد رابط الـ frontend

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
