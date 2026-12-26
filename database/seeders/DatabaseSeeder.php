<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\DeliveryState;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            LevelSeeder::class,
            UserSeeder::class,
            NoticeSeeder::class,
            FaqSeeder::class,
            FeatureSeeder::class,
            SosmedSeeder::class,
            PageSeeder::class,
            CategoryLabelSeeder::class,
            CategorySeeder::class,
            AddressSeeder::class,
            SettingAddressSeeder::class,
            HomepageContentSeeder::class,
            VariantSeeder::class,
            VariantValueSeeder::class,
            ProductDetailSeeder::class,
            CategoryProductSeeder::class,
            DimentionSeeder::class,
            BidSeeder::class,
            CommentSeeder::class,
            CartSeeder::class,
            // AreaSeeder::class, //tidak digunakan karena langsung ke endpoint biteship
            DeliveryStateSeeder::class,
        ]);
    }
}
