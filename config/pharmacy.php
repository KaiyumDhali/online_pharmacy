<?php

// Non-pharmacy modules are switched off. Set one to true to bring it back (menu + routes).
return [
    'modules' => [
        'manufacturing' => false, // production, raw material, finished goods
        'variations'    => false, // product group, fragrance, colour, size
        'service'       => false, // product services
        'hr'            => false, // employee, attendance, leave, payroll
    ],
];
