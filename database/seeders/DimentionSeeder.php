<?php

namespace Database\Seeders;

use App\Models\Dimention;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DimentionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Product::doesntHave('dimention')->get() as $product) {
            Dimention::create([
                'product_id' => $product->id,
                'length' => 20,
                'width' => 15,
                'height' => 10,
            ]);
        }
    }
}
