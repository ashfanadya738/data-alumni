<?php

return [
    'merchant_id' => env('MIDTRANS_MERCHANT_ID'),
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => true,
    'is_3ds' => true,
  'harga' => [
    'bulanan'    => 50000,
    'tiga_bulan' => 135000,
    'enam_bulan' => 240000,  // tambah ini
    'tahunan'    => 480000,
],
];