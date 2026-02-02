<?php

return [
    'admin' => env('ADMIN_EMAIL', 'admin@tournament-platform.com'),
    
    'games' => [
        'PUBG' => 'PUBG Mobile',
        'Free Fire' => 'Free Fire',
        'Mobile Legends' => 'Mobile Legends',
        'VALORANT' => 'VALORANT',
        'Dota 2' => 'Dota 2',
        'CS2' => 'Counter-Strike 2',
    ],
    
    'payment_methods' => [
        'bkash' => 'bKash',
        'nagad' => 'Nagad',
        'rocket' => 'Rocket',
    ],
    
    'tournament_status' => [
        'upcoming' => 'Upcoming',
        'active' => 'Active',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ],
    
    'match_status' => [
        'scheduled' => 'Scheduled',
        'live' => 'Live',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ],
];
