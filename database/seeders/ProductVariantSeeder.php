<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(ProductSeeder::class);

        $products = [
            'bayam-hijau-segar-ikat' => [
                ['name' => null, 'sku' => 'bayam-segar-ori', 'price' => 5000, 'stock' => 100, 'weight' => 250],
            ],
            'kangkung-hidroponik-segar-ikat' => [
                ['name' => '500g Organik Super', 'sku' => 'kangkung-500g-org', 'price' => 9000, 'stock' => 100, 'weight' => 500],
                ['name' => '1kg Organik Super', 'sku' => 'kangkung-1kg-org', 'price' => 16000, 'stock' => 100, 'weight' => 1000],
                ['name' => '1kg Standar Segar', 'sku' => 'kangkung-1kg-std', 'price' => 13000, 'stock' => 100, 'weight' => 1000],
                ['name' => '500g Standar Segar', 'sku' => 'kangkung-500g-std', 'price' => 7500, 'stock' => 100, 'weight' => 500],
            ],
            'wortel-manis-berastagi-super-1kg' => [
                ['name' => null, 'sku' => 'wortel-berastagi-1kg', 'price' => 18000, 'stock' => 150, 'weight' => 1000],
            ],
            'tomat-merah-segar-pilihan-500gr' => [
                ['name' => null, 'sku' => 'tomat-merah-500g', 'price' => 12000, 'stock' => 200, 'weight' => 500],
            ],
            'kentang-granola-dieng-1kg' => [
                ['name' => null, 'sku' => 'kentang-dieng-1kg', 'price' => 22000, 'stock' => 150, 'weight' => 1000],
            ],
            'brokoli-hijau-segar-bebas-pestisida-500gr' => [
                ['name' => null, 'sku' => 'brokoli-hijau-500g', 'price' => 16000, 'stock' => 100, 'weight' => 500],
            ],
            'bawang-merah-brebes-pilihan-500gr' => [
                ['name' => null, 'sku' => 'bawang-merah-500g', 'price' => 26000, 'stock' => 180, 'weight' => 500],
            ],
            'cabai-rawit-merah-segar-pedas-250gr' => [
                ['name' => null, 'sku' => 'cabai-rawit-250g', 'price' => 19000, 'stock' => 120, 'weight' => 250],
            ],
            'pakcoy-hidroponik-organik-250gr' => [
                ['name' => null, 'sku' => 'pakcoy-hidro-250g', 'price' => 8000, 'stock' => 150, 'weight' => 250],
            ],
            'jamur-tiram-putih-segar-250gr' => [
                ['name' => null, 'sku' => 'jamur-tiram-250g', 'price' => 10000, 'stock' => 140, 'weight' => 250],
            ],
        ];

        foreach ($products as $slug => $variants) {
            $product = Product::where('slug', $slug)->firstOrFail();

            foreach ($variants as $attributes) {
                $variant = ProductVariant::firstOrNew(['sku' => $attributes['sku']]);
                $variant->product_id = $product->id;
                $variant->product_variant_name = $attributes['name'];
                $variant->sku = $attributes['sku'];
                $variant->price = $attributes['price'];
                $variant->stock = $attributes['stock'];
                $variant->weight = $attributes['weight'];
                $variant->active = true;
                $variant->save();
            }
        }
    }
}
