<?php

return [
    'name' => env('VILLA_NAME', 'Villa A'),
    'tagline' => [
        'id' => 'Tempat menginap nyaman untuk liburan Anda.',
        'en' => 'A comfortable place to stay for your holiday.',
    ],
    'description' => [
        'id' => 'Deskripsi singkat villa. Ganti dengan teks asli.',
        'en' => 'Short villa description. Replace with the real text.',
    ],
    'address' => 'Jalan A, Desa Bongkasa, abiansemal, Badung, Bali.',
    'phone' => '087762908293',
    'email' => 'monsterravilla@gmail.com',

    'payment_hours' => (int) env('VILLA_PAYMENT_HOURS', 2),
    'bank' => [
        'name' => env('VILLA_BANK_NAME', 'Nama Bank'),
        'account_number' => env('VILLA_BANK_ACCOUNT', '0000000000'),
        'account_holder' => env('VILLA_BANK_HOLDER', 'Nama Pemilik Rekening'),
    ],

    'hero_images' => ['images/hero/1.png', 'images/hero/2.png'],

    'about' => [
        'title' => ['id' => 'Tentang Villa A', 'en' => 'About Villa A'],
        'paragraphs' => [
            'id' => [
                'Paragraf pertama tentang villa Anda. Ganti dengan teks asli.',
                'Paragraf kedua: suasana, fasilitas, dan keunggulan villa.',
            ],
            'en' => [
                'First paragraph about your villa. Replace with the real text.',
                'Second paragraph: atmosphere, facilities, and what makes the villa special.',
            ],
        ],
        'highlights' => [
            ['icon' => 'map-pin', 'id' => 'Lokasi strategis', 'en' => 'Great location'],
            ['icon' => 'sparkles', 'id' => 'Suasana tenang dan asri', 'en' => 'Calm, green surroundings'],
            ['icon' => 'heart', 'id' => 'Pelayanan ramah', 'en' => 'Friendly service'],
        ],
    ],

    'notify_emails' => env('VILLA_NOTIFY_EMAILS', ''), // pisahkan dengan koma; kosong = semua admin dan owner aktif
    'whatsapp' => env('VILLA_WHATSAPP', '6287762908293'),            // contoh: 6281234567890 (tanpa + dan tanpa 0 di depan)
    'maps_url' => env('VILLA_MAPS_URL', 'https://maps.app.goo.gl/kPHErA5A6DgJi5u56'),            // tautan "Buka di Google Maps"
    'maps_embed_url' => env('VILLA_MAPS_EMBED_URL', 'https://www.google.com/maps/embed?pb=!4v1796977044838!6m8!1m7!1sLbZXLoMBksSKUggxdFnWBg!2m2!1d-8.523577893765863!2d115.2285304121431!3f306.6003507698188!4f2.1113321679837895!5f0.7820865974627469'), // nilai src dari kode sematan peta
    'social' => [
        'instagram' => env('VILLA_INSTAGRAM', ''),
        'facebook' => env('VILLA_FACEBOOK', ''),
        'tiktok' => env('VILLA_TIKTOK', ''),
    ],

    'hours' => [
        'id' => 'Resepsionis buka setiap hari, 08.00 - 21.00 WITA',
        'en' => 'Front desk open daily, 08:00 AM - 09:00 PM',
    ],

    'facilities' => [
        [
            'icon' => 'sun',
            'image' => 'images/facilities/pool1.jpg', // opsional, kosongkan ('') jika belum ada foto
            'name' => ['id' => 'Kolam Renang', 'en' => 'Swimming Pool'],
            'description' => [
                'id' => 'Deskripsi singkat fasilitas. Ganti dengan teks asli.',
                'en' => 'Short facility description. Replace with the real text.',
            ],
        ],
        [
            'icon' => 'wifi',
            'image' => 'images/facilities/wifi.jpg',
            'name' => ['id' => 'Wi-Fi Gratis', 'en' => 'Free Wi-Fi'],
            'description' => [
                'id' => 'Deskripsi singkat fasilitas. Ganti dengan teks asli.',
                'en' => 'Short facility description. Replace with the real text.',
            ],
        ],
        [
            'icon' => 'sparkles',
            'image' => 'images/facilities/flattv.jpg',
            'name' => ['id' => 'Kamar Tidur', 'en' => 'Bedroom'],
            'description' => [
                'id' => 'Deskripsi singkat fasilitas. Ganti dengan teks asli.',
                'en' => 'Short facility description. Replace with the real text.',
            ],
        ],
        [
            'icon' => 'home-modern',
            'image' => 'images/facilities/terrace.jpg',
            'name' => ['id' => 'Area Santai', 'en' => 'Lounge Area'],
            'description' => [
                'id' => 'Deskripsi singkat fasilitas. Ganti dengan teks asli.',
                'en' => 'Short facility description. Replace with the real text.',
            ],
        ],
        [
            'icon' => 'key',
            'image' => 'images/facilities/privatebath.jpg',
            'name' => ['id' => 'Kamar Mandi', 'en' => 'Bath Room'],
            'description' => [
                'id' => 'Deskripsi singkat fasilitas. Ganti dengan teks asli.',
                'en' => 'Short facility description. Replace with the real text.',
            ],
        ],
        [
            'icon' => 'tv',
            'image' => 'images/facilities/flattv.jpg',
            'name' => ['id' => 'Flat Tv', 'en' => 'Flat Tv'],
            'description' => [
                'id' => 'Deskripsi singkat fasilitas. Ganti dengan teks asli.',
                'en' => 'Short facility description. Replace with the real text.',
            ],
        ],
        [
            'icon' => 'tv',
            'image' => 'images/facilities/flattv.jpg',
            'name' => ['id' => 'Kebun Tropikal', 'en' => 'Tropical Garden'],
            'description' => [
                'id' => 'Deskripsi singkat fasilitas. Ganti dengan teks asli.',
                'en' => 'Short facility description. Replace with the real text.',
            ],
        ],
    ],

    'checkin_time' => env('VILLA_CHECKIN_TIME', '14:00'),
    'checkout_time' => env('VILLA_CHECKOUT_TIME', '12:00'),
];
