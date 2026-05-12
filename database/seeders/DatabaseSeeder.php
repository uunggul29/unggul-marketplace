<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kopi Gayo Premium',
                'description' => 'Biji kopi pilihan dari dataran tinggi Gayo Aceh, diproses dengan teknik semi-washed.',
                'price' => 125000,
                'image' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=500',
            ],
            [
                'name' => 'Mechanical Keyboard RGB',
                'description' => 'Keyboard mekanik dengan switch biru yang tactile dan lampu RGB yang bisa dikustomisasi.',
                'price' => 850000,
                'image' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?q=80&w=500',
            ],
            [
                'name' => 'Minimalist Desk Lamp',
                'description' => 'Lampu meja dengan desain skandinavia, cocok untuk mempercantik ruang kerja Anda.',
                'price' => 320000,
                'image' => 'https://images.unsplash.com/photo-1534073828943-f801091bb18c?q=80&w=500',
            ],
            [
                'name' => 'Stainless Steel Tumbler',
                'description' => 'Botol minum tahan panas dan dingin hingga 12 jam dengan desain ramping.',
                'price' => 185000,
                'image' => 'https://images.unsplash.com/photo-1517142089942-ba376ce32a2e?q=80&w=500',
            ],
            [
                'name' => 'Wireless Headphone',
                'description' => 'Suara jernih dengan noise cancelling dan daya tahan baterai hingga 40 jam.',
                'price' => 1200000,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=500',
            ],
            [
                'name' => 'Organic Face Wash',
                'description' => 'Pembersih wajah dari bahan alami, aman untuk semua jenis kulit.',
                'price' => 95000,
                'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?q=80&w=500',
            ],
            [
                'name' => 'Matte Leather Wallet',
                'description' => 'Dompet kulit sapi asli dengan finishing matte yang elegan dan tahan lama.',
                'price' => 275000,
                'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?q=80&w=500',
            ],
            [
                'name' => 'Smart Watch Pro',
                'description' => 'Lacak kesehatan dan aktivitas harian Anda dengan sensor detak jantung presisi.',
                'price' => 2450000,
                'image' => 'https://images.unsplash.com/photo-1544117518-30dd07b5cfa6?q=80&w=500',
            ],
            [
                'name' => 'Scented Candle - Lavender',
                'description' => 'Lilin aromaterapi untuk menciptakan suasana tenang dan rileks di kamar.',
                'price' => 65000,
                'image' => 'https://images.unsplash.com/photo-1603006905003-be475563bc59?q=80&w=500',
            ],
            [
                'name' => 'Portable Powerbank 20k',
                'description' => 'Kapasitas besar 20.000mAh dengan pengisian daya cepat (Fast Charging).',
                'price' => 380000,
                'image' => 'https://images.unsplash.com/photo-1609091839697-5c14122424a4?q=80&w=500',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
