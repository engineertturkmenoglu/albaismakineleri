<?php

return [
    'name' => 'Alba İş Makineleri A.Ş.',
    'email' => env('COMPANY_EMAIL', 'info@albaismakineleri.com'),
    'phone' => '+90 212 000 00 00',
    'address' => 'İkitelli OSB, İstanbul, Türkiye',

    // Havale / EFT banka hesapları
    'bank_accounts' => [
        [
            'bank' => 'Ziraat Bankası',
            'holder' => 'Alba İş Makineleri A.Ş.',
            'iban' => 'TR00 0001 0000 0000 0000 0000 01',
        ],
        [
            'bank' => 'İş Bankası',
            'holder' => 'Alba İş Makineleri A.Ş.',
            'iban' => 'TR00 0006 4000 0000 0000 0000 02',
        ],
    ],
];
