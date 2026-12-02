<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'hero' => [
                'is_show' => true,
                'title' => 'Sayur segar, langsung dari kebun',
                'description' => 'Belanja sayuran pilihan dari petani lokal. Dipanen segar, disortir dengan teliti, lalu diantar praktis sampai ke rumah.',
                'show_items' => 10,
            ],
            'promo' => [
                'is_show' => true,
                'title' => 'Promo panen hari ini',
                'description' => 'Nikmati harga spesial untuk sayur pilihan. Stok segar terbatas, pesan sebelum kehabisan.',
                'show_items' => 6,
            ],
            'auction' => [
                'is_show' => true,
                'title' => 'Lelang hasil panen',
                'description' => 'Tawar paket panen segar dari mitra tani dan dapatkan penawaran terbaik sebelum waktu lelang berakhir.',
                'show_items' => 3,
            ],
            'product' => [
                'is_show' => true,
                'title' => 'Sayur pilihan terbaru',
                'description' => 'Temukan sayuran hijau, sayur buah, umbi, jamur, dan bumbu dapur untuk menu sehat keluarga.',
                'show_items' => 10,
            ],
            'testimonial' => [
                'is_show' => true,
                'title' => 'Cerita pelanggan',
                'description' => 'Testimoni contoh untuk pratinjau tampilan; ganti dengan ulasan pelanggan asli sebelum publikasi.',
                'show_items' => 5,
            ],
            'faq' => [
                'is_show' => true,
                'title' => 'Pertanyaan seputar sayur segar',
                'description' => 'Informasi pemesanan, kesegaran produk, garansi, dan pengiriman.',
                'show_items' => 10,
            ],
            'brand' => [
                'is_show' => true,
                'title' => 'Mitra petani lokal',
                'description' => 'Logo dan nama contoh untuk pratinjau; sesuaikan dengan mitra resmi sebelum publikasi.',
                'show_items' => 9,
            ],
            'link' => [
                'is_show' => true,
                'title' => 'BeliMakan.id',
                'description' => 'Belanja sayur segar langsung dari petani lokal.',
                'show_items' => 10,
            ],
        ];

        foreach ($settings as $sectionName => $attributes) {
            $setting = Setting::where('section_name', $sectionName)
                ->orderByDesc('id')
                ->first() ?? new Setting(['section_name' => $sectionName]);

            $setting->fill($attributes);
            $setting->save();
        }
    }
}
