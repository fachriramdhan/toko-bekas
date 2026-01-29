<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Subcategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'subcategory' => 'celana-panjang',
                'name' => "Celana Jeans Levi's 501",
                'price' => 180000,
                'stock' => 3,
                'condition' => 'like_new',
                'description' => 'Celana jeans original, jarang dipakai, tidak sobek.',
                'attributes' => [
                    'Ukuran' => '32',
                    'Kondisi' => 'Sangat Baik'
                ]
            ],
            [
                'subcategory' => 'kaos',
                'name' => 'Kaos Uniqlo Airism',
                'price' => 75000,
                'stock' => 5,
                'condition' => 'good',
                'description' => 'Nyaman dipakai, warna masih bagus.',
                'attributes' => [
                    'Ukuran' => 'L'
                ]
            ],
            [
                'subcategory' => 'kemeja',
                'name' => 'Kemeja Flanel H&M',
                'price' => 90000,
                'stock' => 2,
                'condition' => 'good',
                'description' => 'Kemeja flanel lengan panjang.',
                'attributes' => [
                    'Ukuran' => 'M'
                ]
            ],
            [
                'subcategory' => 'jaket',
                'name' => 'Jaket Hoodie Adidas',
                'price' => 220000,
                'stock' => 1,
                'condition' => 'like_new',
                'description' => 'Original, hangat dan nyaman.',
                'attributes' => [
                    'Ukuran' => 'L'
                ]
            ],
            [
                'subcategory' => 'laptop',
                'name' => 'Lenovo ThinkPad X240',
                'price' => 2800000,
                'stock' => 1,
                'condition' => 'good',
                'description' => 'i5 Gen 4, RAM 8GB, SSD 256GB',
                'attributes' => [
                    'Processor' => 'Intel i5 Gen 4',
                    'RAM' => '8GB',
                    'Storage' => 'SSD 256GB'
                ]
            ],
            [
                'subcategory' => 'part-laptop',
                'name' => 'RAM DDR4 8GB',
                'price' => 250000,
                'stock' => 4,
                'condition' => 'good',
                'description' => 'Normal, no minus.',
                'attributes' => [
                    'Tipe' => 'DDR4',
                    'Kapasitas' => '8GB'
                ]
            ],
            [
                'subcategory' => 'kamera',
                'name' => 'Canon EOS 700D',
                'price' => 4200000,
                'stock' => 1,
                'condition' => 'good',
                'description' => 'Termasuk lensa kit 18-55mm.',
                'attributes' => [
                    'Resolusi' => '18MP',
                    'Lensa' => '18-55mm'
                ]
            ],
            [
                'subcategory' => 'arduino-accessories',
                'name' => 'Arduino Uno R3',
                'price' => 120000,
                'stock' => 6,
                'condition' => 'good',
                'description' => 'Normal, cocok untuk project IoT.',
                'attributes' => [
                    'Board' => 'Uno R3'
                ]
            ],
            [
                'subcategory' => 'arduino-accessories',
                'name' => 'Sensor Ultrasonik HC-SR04',
                'price' => 25000,
                'stock' => 10,
                'condition' => 'new',
                'description' => 'Sensor jarak ultrasonic.',
                'attributes' => [
                    'Tipe' => 'HC-SR04'
                ]
            ],
            [
                'subcategory' => 'raspberry-pi-accessories',
                'name' => 'Raspberry Pi 4 Model B 4GB',
                'price' => 950000,
                'stock' => 1,
                'condition' => 'good',
                'description' => 'Lengkap dengan casing dan adaptor.',
                'attributes' => [
                    'RAM' => '4GB'
                ]
            ],
        ];

        foreach ($products as $item) {
            $subcategory = Subcategory::where('slug', $item['subcategory'])->first();

            if (!$subcategory) continue;

            $product = Product::create([
                'subcategory_id' => $subcategory->id,
                'name' => $item['name'],
                'slug' => Str::slug($item['name']),
                'description' => $item['description'],
                'price' => $item['price'],
                'stock' => $item['stock'],
                'condition' => $item['condition'],
                'status' => 'active',
                'whatsapp_link' => 'https://wa.me/6281234567890',
                'shopee_link' => 'https://shopee.co.id',
            ]);

            foreach ($item['attributes'] as $key => $value) {
                ProductAttribute::create([
                    'product_id' => $product->id,
                    'attribute_key' => $key,
                    'attribute_value' => $value,
                ]);
            }
        }
    }
}