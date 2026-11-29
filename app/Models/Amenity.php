<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Amenity extends Model
{
    /** Daftar ikon yang boleh dipakai (nama heroicons, versi outline). */
    public const ICONS = [
        'cloud' => 'Pendingin udara (AC)',
        'wifi' => 'Wi-Fi',
        'tv' => 'Televisi',
        'fire' => 'Air panas',
        'lock-closed' => 'Brankas',
        'cake' => 'Sarapan',
        'sun' => 'Balkon / teras',
        'beaker' => 'Dapur kecil',
        'sparkles' => 'Kebersihan harian',
        'home-modern' => 'Ruang tamu / bangunan',
        'key' => 'Akses mandiri',
        'moon' => 'Tempat tidur',
        'light-bulb' => 'Penerangan',
        'bell' => 'Layanan kamar',
        'phone' => 'Telepon',
        'speaker-wave' => 'Audio',
        'musical-note' => 'Musik',
        'computer-desktop' => 'Meja kerja',
        'video-camera' => 'Keamanan (CCTV)',
        'shield-check' => 'Keamanan',
        'truck' => 'Antar-jemput / parkir',
        'camera' => 'Pemandangan',
        'heart' => 'Romantis',
        'user-group' => 'Cocok untuk keluarga',
        'face-smile' => 'Ramah anak',
        'paint-brush' => 'Dekorasi',
        'gift' => 'Hadiah selamat datang',
        'star' => 'Premium',
    ];

    protected $fillable = ['name', 'name_en', 'icon', 'sort_order'];

    public function roomTypes()
    {
        return $this->belongsToMany(RoomType::class);
    }

    protected function label(): Attribute
    {
        return Attribute::get(fn() => app()->getLocale() === 'en' && filled($this->name_en)
            ? $this->name_en
            : $this->name);
    }
}
