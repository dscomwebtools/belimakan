<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::firstOrCreate(
            ['slug' => 'bayam-hijau-segar-ikat'],
            [
                'name' => 'Bayam Hijau Segar (Ikat)',
                'description' => 'Sayur bayam hijau segar dipanen langsung setiap pagi dari kebun mitra petani lokal. Daun segar hijau cerah, kaya zat besi, dan sangat cocok untuk menu sayur bening keluarga.',
            ]
        );
        
        Product::firstOrCreate(
            ['slug' => 'kangkung-hidroponik-segar-ikat'],
            [
                'name' => 'Kangkung Hidroponik Segar (Ikat)',
                'description' => 'Kangkung hidroponik berkualitas tinggi, bersih dari tanah dan bebas pestisida kimia berbahaya. Tekstur batang renyah gurih, lezat dimasak tumis terasi atau cah kangkung.',
            ]
        );
        
        Product::firstOrCreate(
            ['slug' => 'wortel-manis-berastagi-super-1kg'],
            [
                'name' => 'Wortel Manis Berastagi Super (1 Kg)',
                'description' => 'Wortel pilihan dari dataran tinggi Berastagi. Warna oranye cerah, renyah, manis segar alami, dan kaya vitamin A. Sangat baik untuk sup maupun minuman jus kesehatan.',
            ]
        );
        
        Product::firstOrCreate(
            ['slug' => 'tomat-merah-segar-pilihan-500gr'],
            [
                'name' => 'Tomat Merah Segar Pilihan (500 gr)',
                'description' => 'Tomat merah segar dengan tingkat kematangan pas di pohon. Tekstur kenyal padat dan kaya antioksidan likopen. Sempurna untuk masakan sambal, sup, dan jus segar harian.',
            ]
        );
        
        Product::firstOrCreate(
            ['slug' => 'kentang-granola-dieng-1kg'],
            [
                'name' => 'Kentang Granola Dieng (1 Kg)',
                'description' => 'Kentang Granola super dari pegunungan Dieng. Bertekstur pulen lembut saat dimasak dan kulit mulus bersih. Pilihan terbaik untuk perkedel, rendang, dan kentang goreng.',
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'brokoli-hijau-segar-bebas-pestisida-500gr'],
            [
                'name' => 'Brokoli Hijau Segar Bebas Pestisida (500 gr)',
                'description' => 'Brokoli hijau segar berdaun padat tanpa pestisida kimia. Kaya akan serat tinggi, kalsium, dan vitamin C. Pilihan sehat tepat untuk menu diet sehat dan sayur kukus si kecil.',
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'bawang-merah-brebes-pilihan-500gr'],
            [
                'name' => 'Bawang Merah Brebes Pilihan (500 gr)',
                'description' => 'Bawang merah asli dari Brebes dengan aroma wangi yang kuat, umbi padat, kering alami dan rasa gurih khas. Bikin setiap masakan dan bumbu dapur Anda makin sedap.',
            ]
        );
        
        Product::firstOrCreate(
            ['slug' => 'cabai-rawit-merah-segar-pedas-250gr'],
            [
                'name' => 'Cabai Rawit Merah Segar Pedas (250 gr)',
                'description' => 'Cabai rawit merah segar dengan tingkat kepedasan maksimal. Dipetik langsung dalam kondisi merah matang, bersih, segar tahan lama, cocok untuk pecinta pedas sejati.',
            ]
        );
        
        Product::firstOrCreate(
            ['slug' => 'pakcoy-hidroponik-organik-250gr'],
            [
                'name' => 'Pakcoy Hidroponik Organik (250 gr)',
                'description' => 'Pakcoy segar berbatang putih renyah dan berdaun hijau segar. Dibudidayakan secara hidroponik higienis, sangat pas untuk tumisan bawang putih, shabu-shabu, dan mie kuah.',
            ]
        );

        Product::firstOrCreate(
            ['slug' => 'jamur-tiram-putih-segar-250gr'],
            [
                'name' => 'Jamur Tiram Putih Segar (250 gr)',
                'description' => 'Jamur tiram putih segar hasil budidaya kumbung modern yang steril. Tekstur kenyal lembut menyerupai daging, kaya protein nabati, sedap dimasak tumis atau jamur krispi.',
            ]
        );
    }
}
