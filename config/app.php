<?php

use App\Support\Env;

return [
    'app' => [
        'name' => Env::get('APP_NAME', 'Mini Event Booking'),
        'env' => Env::get('APP_ENV', 'dev'),
        'url' => Env::get('APP_URL', 'http://localhost:8000'),
        'organizer' => Env::get('ORGANIZER_NAME', 'University Tech Club'),
        'max_tickets_per_order' => Env::int('MAX_TICKETS_PER_ORDER', 3), 
    ],
];