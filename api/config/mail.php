<?php

return [
    'driver' => 'brevo',
    'api_key' => env('BREVO_API_KEY'),
    'sender_email' => env('BREVO_SENDER_EMAIL', 'no-reply@clubvital.local'),
    'sender_name' => env('BREVO_SENDER_NAME', 'ClubVital'),
];
