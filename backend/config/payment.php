<?php
return [
    'whatsapp_number' => env('WHATSAPP_NUMBER','923406888780'),
    'jazzcash' => [
        'mode'           => env('JAZZCASH_MODE','sandbox'),
        'merchant_id'    => env('JAZZCASH_MERCHANT_ID',''),
        'password'       => env('JAZZCASH_PASSWORD',''),
        'integrity_salt' => env('JAZZCASH_INTEGRITY_SALT',''),
        'return_url'     => env('JAZZCASH_RETURN_URL',''),
        'endpoint_mwallet'=>'https://sandbox.jazzcash.com.pk/ApplicationAPI/API/2.0/Purchase/DoMWalletTransaction',
    ],
    'easypaisa' => [
        'mode'       => env('EASYPAISA_MODE','sandbox'),
        'store_id'   => env('EASYPAISA_STORE_ID',''),
        'hash_key'   => env('EASYPAISA_HASH_KEY',''),
        'return_url' => env('EASYPAISA_RETURN_URL',''),
        'endpoint'   => 'https://easypay.easypaisa.com.pk/easypay/Index.jsf',
        'endpoint_api'=>'https://easypaystg.easypaisa.com.pk/easypay-service/rest/v4/initiate-ma-transaction',
    ],
    'bank' => [
        'name'           => env('BANK_NAME','Meezan Bank'),
        'account_title'  => env('BANK_ACCOUNT_TITLE','Lamlibaas Kids'),
        'account_number' => env('BANK_ACCOUNT_NUMBER',''),
        'iban'           => env('BANK_IBAN',''),
    ],
];
