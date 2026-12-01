<?php

return [
    'required' => ':attribute alanı zorunludur.',
    'email' => ':attribute geçerli bir e-posta adresi olmalıdır.',
    'unique' => 'Bu :attribute zaten kullanılıyor.',
    'confirmed' => ':attribute tekrarı eşleşmiyor.',
    'min' => [
        'string' => ':attribute en az :min karakter olmalıdır.',
        'numeric' => ':attribute en az :min olmalıdır.',
    ],
    'max' => [
        'string' => ':attribute en fazla :max karakter olabilir.',
        'numeric' => ':attribute en fazla :max olabilir.',
    ],
    'numeric' => ':attribute sayısal olmalıdır.',
    'string' => ':attribute metin olmalıdır.',
    'current_password' => 'Şifre hatalı.',

    'attributes' => [
        'name' => 'ad soyad',
        'email' => 'e-posta',
        'password' => 'şifre',
        'phone' => 'telefon',
        'company' => 'firma',
        'customer_name' => 'ad soyad',
        'customer_email' => 'e-posta',
        'customer_phone' => 'telefon',
        'shipping_address' => 'adres',
        'city' => 'il',
        'district' => 'ilçe',
    ],
];
