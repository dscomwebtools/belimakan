<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductPicture;
use Illuminate\Database\Seeder;

class ProductPictureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(ProductSeeder::class);

        $products = [
            'bayam-hijau-segar-ikat' => 'bayam.jpg',
            'kangkung-hidroponik-segar-ikat' => 'kangkung.jpg',
            'wortel-manis-berastagi-super-1kg' => 'wortel.jpg',
            'tomat-merah-segar-pilihan-500gr' => 'tomat.jpg',
            'kentang-granola-dieng-1kg' => 'kentang.jpg',
            'brokoli-hijau-segar-bebas-pestisida-500gr' => 'brokoli.jpg',
            'bawang-merah-brebes-pilihan-500gr' => 'bawang-merah.jpg',
            'cabai-rawit-merah-segar-pedas-250gr' => 'cabai-rawit.jpg',
            'pakcoy-hidroponik-organik-250gr' => 'pakcoy.jpg',
            'jamur-tiram-putih-segar-250gr' => 'jamur-tiram.jpg',
        ];

        foreach ($products as $slug => $filename) {
            $product = Product::where('slug', $slug)->firstOrFail();
            $picture = ProductPicture::where('product_id', $product->id)
                ->whereNull('variant_id')
                ->first() ?? new ProductPicture();

            $picture->product_id = $product->id;
            $picture->variant_id = null;
            $picture->path = 'product-pictures/' . $filename;
            $picture->save();
        }
    }
}
