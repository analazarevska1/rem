<?php

/* Facts shown on the public website. Change them here, not in the views. */

return [
    // Taken from www.rem.mk on 13.12.2026.
    'email' => 'info@rem.mk',
    'phone' => '+389 70 886 624',
    'instagram' => 'https://www.instagram.com/remrealestate.mk/',
    'linkedin' => null,
    'facebook' => null,

    // Where the contact form is sent.
    'contact_to' => env('CONTACT_EMAIL', env('MAIL_FROM_ADDRESS')),

    // From the design. CONFIRM WITH REM before this goes live.
    'stats' => ['experience' => '12+', 'occupancy' => '96%', 'response' => '48h'],

    // Sample listings. Names are in lang/*/app.php under site.property.
    'properties' => [
        ['key' => 'hillside', 'price' => 395000, 'size' => 142, 'bed' => 3, 'bath' => 2],
        ['key' => 'garden', 'price' => 460000, 'size' => 210, 'bed' => 4, 'bath' => 3],
        ['key' => 'penthouse', 'price' => 520000, 'size' => 176, 'bed' => 3, 'bath' => 3],
    ],

    'rooms' => ['bedroom', 'kitchen', 'lounge'],

    // How many bullet points each service has in the language files.
    'services' => ['transactions' => 2, 'management' => 3, 'transformation' => 4, 'additional' => 0],
];
