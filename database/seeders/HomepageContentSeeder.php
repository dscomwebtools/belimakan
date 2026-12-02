<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomepageContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            ProductSeeder::class,
            ProductVariantSeeder::class,
            ProductPictureSeeder::class,
            PromoSeeder::class,
            AuctionSeeder::class,
            TestimonialSeeder::class,
            BrandSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
