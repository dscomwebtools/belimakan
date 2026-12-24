<?php

namespace Database\Seeders;

use App\Models\Auction;
use App\Models\Product;
use Illuminate\Database\Seeder;

class AuctionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call(ProductVariantSeeder::class);

        $auctions = [
            'bayam-hijau-segar-ikat' => [
                'days' => 1,
                'bid_start' => 25000,
                'bid_increment' => 5000,
                'rules' => 'Paket panen bayam segar 10 ikat dari kebun mitra. Dipanen dan dikirim setelah lelang berakhir.',
            ],
            'kangkung-hidroponik-segar-ikat' => [
                'days' => 2,
                'bid_start' => 40000,
                'bid_increment' => 5000,
                'rules' => 'Keranjang kangkung hidroponik premium 5 kg, higienis dan siap diolah.',
            ],
            'wortel-manis-berastagi-super-1kg' => [
                'days' => 3,
                'bid_start' => 60000,
                'bid_increment' => 10000,
                'rules' => 'Peti wortel manis Berastagi grade super 10 kg dari panen pilihan.',
            ],
        ];

        foreach ($auctions as $slug => $attributes) {
            $product = Product::where('slug', $slug)->firstOrFail();
            $auction = Auction::where('product_id', $product->id)->first() ?? new Auction();
            $auction->product_id = $product->id;
            $auction->active = true;
            $auction->endtime = now()->addDays($attributes['days']);
            $auction->bid_start = $attributes['bid_start'];
            $auction->bid_increment = $attributes['bid_increment'];
            $auction->rules = $attributes['rules'];
            $auction->save();
        }
    }
}
