<?php

namespace App\Controllers;

class HomeController
{
    public function index(array $config, array $events): array
    {
        return [
            'app_name' => $config['app']['name'],
            'organizer' => $config['app']['organizer'],
            'max_tickets' => $config['app']['max_tickets_per_order'],
            'events' => $events
        ];
    }
}