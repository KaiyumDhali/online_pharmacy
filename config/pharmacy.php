<?php

// Non-pharmacy modules are switched off. Set one to true to bring it back (menu + routes).
return [
    // ONLY for a separate demo installation with its own database and sample data.
    // true = registered customers can use the software. Never enable on the live shop.
    'demo_mode' => (bool) env('PHARMACY_DEMO_MODE', false),

    'modules' => [
        'manufacturing' => false, // production, raw material, finished goods
        'variations'    => false, // product group, fragrance, colour, size
        'service'       => false, // product services
        'hr'            => false, // employee, attendance, leave, payroll
    ],
];
