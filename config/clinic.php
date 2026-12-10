<?php

return [
    'phone' => env('CLINIC_PHONE', '+905065444446'),
    'phone_secondary' => env('CLINIC_PHONE_SECONDARY', '+905065444447'),
    'email' => env('CLINIC_EMAIL', 'info@benewclinic.net'),
    'website' => env('CLINIC_WEBSITE', 'https://benewclinic.net/'),
    'whatsapp' => env('CLINIC_WHATSAPP', '905065444446'),
    'address_en' => env('CLINIC_ADDRESS_EN', 'Benew Aesthetic & Dental Center, City Center'),
    'address_ar' => env('CLINIC_ADDRESS_AR', 'مركز Benew للتجميل والأسنان، وسط المدينة'),
    'maps_url' => env('CLINIC_MAPS_URL', 'https://maps.google.com'),
    'meta_pixel_id' => env('META_PIXEL_ID', ''),
    'social' => [
        'instagram' => env('SOCIAL_INSTAGRAM', 'https://www.instagram.com/benew.clinic.tr/'),
        'facebook' => env('SOCIAL_FACEBOOK', 'https://www.facebook.com/benew.clinic'),
        'tiktok' => env('SOCIAL_TIKTOK', 'https://tiktok.com'),
        'youtube' => env('SOCIAL_YOUTUBE', 'https://youtube.com'),
    ],
];
