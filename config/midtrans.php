<?php
return [
    'server_key' => env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-your-server-key'),
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-your-client-key'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
];
