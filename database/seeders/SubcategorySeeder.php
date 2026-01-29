<?php

namespace Database\Seeders;

use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Database\Seeder;

class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        $pakaian = Category::where('slug', 'pakaian')->first();
        $elektronik = Category::where('slug', 'elektronik')->first();
        $hobi = Category::where('slug', 'hobi-diy')->first();

        $subcategories = [
            // Pakaian
            ['category_id' => $pakaian->id, 'name' => 'Kaos', 'slug' => 'kaos', 'order' => 1],
            ['category_id' => $pakaian->id, 'name' => 'Celana Panjang', 'slug' => 'celana-panjang', 'order' => 2],
            ['category_id' => $pakaian->id, 'name' => 'Celana Pendek', 'slug' => 'celana-pendek', 'order' => 3],
            ['category_id' => $pakaian->id, 'name' => 'Jaket', 'slug' => 'jaket', 'order' => 4],
            ['category_id' => $pakaian->id, 'name' => 'Kemeja', 'slug' => 'kemeja', 'order' => 5],

            // Elektronik
            ['category_id' => $elektronik->id, 'name' => 'Laptop', 'slug' => 'laptop', 'order' => 1],
            ['category_id' => $elektronik->id, 'name' => 'Kamera', 'slug' => 'kamera', 'order' => 2],
            ['category_id' => $elektronik->id, 'name' => 'Part Laptop', 'slug' => 'part-laptop', 'order' => 3],
            ['category_id' => $elektronik->id, 'name' => 'Part Kamera', 'slug' => 'part-kamera', 'order' => 4],

            // Hobi & DIY
            ['category_id' => $hobi->id, 'name' => 'Arduino & Accessories', 'slug' => 'arduino-accessories', 'order' => 1],
            ['category_id' => $hobi->id, 'name' => 'Raspberry Pi & Accessories', 'slug' => 'raspberry-pi-accessories', 'order' => 2],
        ];

        foreach ($subcategories as $subcategory) {
            Subcategory::create($subcategory);
        }
    }
}