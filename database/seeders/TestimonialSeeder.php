<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            'Ibu Ratna' => [
                'img' => 'testimonials/ratna.svg',
                'message' => 'Sayurnya segar seperti baru dipetik. Bayam dan kangkungnya bersih, dikemas rapi, dan langsung siap dimasak.',
            ],
            'Siti Rahma' => [
                'img' => 'testimonials/siti.svg',
                'message' => 'Pesan pagi, sayur sampai sebelum waktu masak. Belanja mingguan jadi lebih praktis dan kualitasnya selalu terjaga.',
            ],
            'Dina Melinda' => [
                'img' => 'testimonials/dina.svg',
                'message' => 'Pilihan sayurnya lengkap, termasuk hidroponik. Tidak perlu repot ke pasar dan bahan makanan keluarga tetap segar.',
            ],
            'Budi Santoso' => [
                'img' => 'testimonials/budi.svg',
                'message' => 'Brokoli, wortel, dan kentangnya berkualitas. Anak-anak jadi lebih semangat makan sayur di rumah.',
            ],
            'Chef Hendra' => [
                'img' => 'testimonials/hendra.svg',
                'message' => 'Sayurannya konsisten segar dan bersih, sangat membantu kebutuhan bahan baku dapur setiap hari.',
            ],
        ];

        foreach ($testimonials as $name => $attributes) {
            Testimonial::updateOrCreate(
                ['name' => $name],
                [
                    'img' => $attributes['img'],
                    'message' => $attributes['message'],
                    'show' => true,
                ]
            );
        }
    }
}
