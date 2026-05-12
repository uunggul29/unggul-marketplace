<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Stik PS3 DualShock Wireless',
                'description' => 'Controller PS3 wireless dengan getaran DualShock, kualitas terbaik untuk rental.',
                'price' => 150000,
                'category_id' => 2, // Aksesoris Game
                'image' => 'https://images.unsplash.com/photo-1592840331052-16e15c2c6f95?q=80&w=500'
            ],
            [
                'name' => 'Paket Rental PS3 10 Jam',
                'description' => 'Promo loyalitas: Main 10 jam gratis 1 jam. Berlaku untuk semua game.',
                'price' => 50000,
                'category_id' => 3, // Rental PlayStation
                'image' => 'https://images.unsplash.com/photo-1526509867162-5b0c0d1b4b33?q=80&w=500'
            ],
            [
                'name' => 'Keyboard Mechanical RGB',
                'description' => 'Keyboard mechanical dengan switch biru dan lampu latar RGB yang bisa diatur.',
                'price' => 450000,
                'category_id' => 1, // Elektronik
                'image' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?q=80&w=500'
            ],
            [
                'name' => 'Monitor LED 24 Inch Full HD',
                'description' => 'Monitor bezel-less dengan refresh rate 75Hz, cocok untuk gaming atau kantor.',
                'price' => 1250000,
                'category_id' => 1, // Elektronik
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?q=80&w=500'
            ],
            [
                'name' => 'Jasa Pembuatan Landing Page',
                'description' => 'Website landing page responsif menggunakan Laravel dan Tailwind CSS.',
                'price' => 750000,
                'category_id' => 5, // Layanan Jasa
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=500'
            ],
            [
                'name' => 'Mouse Gaming Wireless',
                'description' => 'Mouse gaming dengan DPI tinggi dan baterai tahan lama hingga 40 jam.',
                'price' => 320000,
                'category_id' => 2, // Aksesoris Game
                'image' => 'https://images.unsplash.com/photo-1527814732934-94a855461973?q=80&w=500'
            ],
            [
                'name' => 'Headset Gaming 7.1 Surround',
                'description' => 'Audio jernih dengan fitur noise cancellation untuk pengalaman game maksimal.',
                'price' => 550000,
                'category_id' => 2, // Aksesoris Game
                'image' => 'https://images.unsplash.com/photo-1546435770-a3e426ca473b?q=80&w=500'
            ],
            [
                'name' => 'Lisensi OS Original',
                'description' => 'Lisensi resmi sistem operasi untuk kebutuhan komputer kantor atau pribadi.',
                'price' => 250000,
                'category_id' => 4, // Software & App
                'image' => 'https://images.unsplash.com/photo-1587620962725-abab7fe55159?q=80&w=500'
            ],
            [
                'name' => 'Kabel HDMI Gold Plated 3m',
                'description' => 'Kabel HDMI high-speed mendukung resolusi 4K untuk PS3 atau PC ke TV.',
                'price' => 85000,
                'category_id' => 1, // Elektronik
                'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=500'
            ],
            [
                'name' => 'Web Sima (Aset Inventaris)',
                'description' => 'Sistem Informasi Manajemen Aset untuk digitasi alur kerja operasional perusahaan.',
                'price' => 5000000,
                'category_id' => 4, // Software & App
                'image' => 'https://images.unsplash.com/photo-1551288049-bbbda536339a?q=80&w=500'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
