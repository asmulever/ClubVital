<?php

return [
    'secret' => env('JWT_SECRET', 'secret-key-change'),
    'ttl' => (int) env('JWT_TTL', 7200),
    'issuer' => env('JWT_ISSUER', 'clubvital'),
];
