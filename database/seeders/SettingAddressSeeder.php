<?php

namespace Database\Seeders;

use App\Models\SettingAddress;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingAddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (SettingAddress::exists()) {
            return;
        }

        SettingAddress::create([
            'name'        => 'BeliMakan Fresh Market',
            'hp'          => '6281234567890',
            'email'       => 'halo@belimakan.id',
            'address'     => 'Sentra Distribusi Sayur Segar BeliMakan, Jl. Raya Pasar Minggu No. 45',
            'area_id'     => 'IDNP6IDNC148IDND842IDZ12520',
            'area_name'   => 'Pasar Minggu, Jakarta Selatan, DKI Jakarta. 12520',
            'postal_code' => '12520',
            'latitude'    => -6.284167,
            'longitude'   => 106.843611,
            'province'    => 'DKI Jakarta',
            'city'        => 'Jakarta Selatan',
            'district'    => 'Pasar Minggu',
        ]);
    }
}
