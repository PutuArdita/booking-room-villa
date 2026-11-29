<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Pendingin Udara (AC)', 'Air Conditioning', 'cloud'],
            ['Wi-Fi', 'Wi-Fi', 'wifi'],
            ['Televisi', 'Television', 'tv'],
            ['Air Panas', 'Hot Water', 'fire'],
            ['Brankas', 'Safe Box', 'lock-closed'],
            ['Sarapan', 'Breakfast', 'cake'],
            ['Balkon / Teras', 'Balcony / Terrace', 'sun'],
            ['Dapur Kecil', 'Kitchenette', 'beaker'],
            ['Kebersihan Harian', 'Daily Housekeeping', 'sparkles'],
        ] as $i => [$name, $nameEn, $icon]) {
            Amenity::firstOrCreate(
                ['name' => $name],
                ['name_en' => $nameEn, 'icon' => $icon, 'sort_order' => $i + 1],
            );
        }
    }
}
