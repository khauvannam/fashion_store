<?php

return [
    'GEMINI_API_KEY' => env('GEMINI_API_KEY' || ''),
    'GEMINI_URL' => env('GEMINI_URL'),
    'CONTENT_TYPE' => [
        'JSON' => 'application/json',
        'XML' => 'application/xml',
        'FORM' => 'application/x-www-form-urlencoded',
        'MULTIPART' => 'multipart/form-data',
        'TEXT' => 'text/plain'
    ],
    'GEMINI_MODEL' => env('GEMINI_MODEL')
];
