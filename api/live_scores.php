<?php
header('Content-Type: application/json');

// Simulate current world matches (clubs + national teams)
$matches = [
    [
        'home_team' => 'Manchester United',
        'away_team' => 'Liverpool',
        'score' => [rand(0,3), rand(0,3)],
        'minute' => rand(0,90),
        'status' => 'LIVE'
    ],
    [
        'home_team' => 'Real Madrid',
        'away_team' => 'Barcelona',
        'score' => [rand(0,2), rand(0,2)],
        'minute' => rand(0,90),
        'status' => 'LIVE'
    ],
    [
        'home_team' => 'Brazil',
        'away_team' => 'Argentina',
        'score' => [rand(0,2), rand(0,2)],
        'minute' => rand(0,90),
        'status' => 'LIVE'
    ],
    [
        'home_team' => 'Germany',
        'away_team' => 'France',
        'score' => [rand(0,2), rand(0,2)],
        'minute' => rand(0,90),
        'status' => 'LIVE'
    ],
    [
        'home_team' => 'Chelsea',
        'away_team' => 'Arsenal',
        'score' => [rand(0,3), rand(0,3)],
        'minute' => rand(0,90),
        'status' => 'LIVE'
    ]
];

echo json_encode($matches);
