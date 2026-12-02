<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(ProductVariantSeeder::class);

        $promos = [
            'kentang-granola-dieng-1kg' => 15,
            'brokoli-hijau-segar-bebas-pestisida-500gr' => 20,
            'bawang-merah-brebes-pilihan-500gr' => 10,
            'cabai-rawit-merah-segar-pedas-250gr' => 25,
            'pakcoy-hidroponik-organik-250gr' => 30,
            'jamur-tiram-putih-segar-250gr' => 15,
        ];

        foreach ($promos as $slug => $discount) {
            $product = Product::where('slug', $slug)->firstOrFail();
            $promo = Promo::firstOrNew(['product_id' => $product->id]);
            $promo->discount = $discount;
            $promo->active = true;
            $promo->save();
        }
    }
}
