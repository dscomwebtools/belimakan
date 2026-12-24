<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            'Segar Farm Nusantara' => 'partner-logos/segar-farm-nusantara.svg',
            'Tani Makmur Organik' => 'partner-logos/tani-makmur-organik.svg',
            'Kebun Hidroponik Lembang' => 'partner-logos/kebun-hidroponik.svg',
            'Berastagi Fresh' => 'partner-logos/berastagi-fresh.svg',
            'Agro Lestari Malang' => 'partner-logos/agro-lestari.svg',
            'Java Fresh Farm' => 'partner-logos/java-fresh-farm.svg',
            'Sayur Segar Alami' => 'partner-logos/sayur-segar-alami.svg',
            'Bumi Organik Indonesia' => 'partner-logos/bumi-organik.svg',
            'Tani Bahagia' => 'partner-logos/tani-bahagia.svg',
        ];

        foreach ($brands as $name => $logo) {
            Brand::updateOrCreate(
                ['name' => $name],
                ['logo' => $logo, 'link' => null]
            );
        }
    }
}
