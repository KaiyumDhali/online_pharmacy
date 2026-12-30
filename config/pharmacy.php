<?php

// Non-pharmacy modules are switched off. Set one to true to bring it back (menu + routes).
return [
    // This installation is a demo with no real business data, so it is on by default.
    // true = registered customers can use the software. Set false before storing real data.
    'demo_mode' => (bool) env('PHARMACY_DEMO_MODE', true),

    'modules' => [
        'manufacturing' => false, // production, raw material, finished goods
        'variations'    => false, // product group, fragrance, colour, size
        'service'       => false, // product services
        'hr'            => false, // employee, attendance, leave, payroll
    ],
];
