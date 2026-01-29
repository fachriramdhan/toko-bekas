<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pakaian',
                'slug' => 'pakaian',
                'icon' => 'fa-solid fa-shirt',
                'description' => 'Koleksi pakaian bekas berkualitas',
                'order' => 1,
            ],
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'icon' => 'fa-solid fa-laptop',
                'description' => 'Perangkat elektronik second berkualitas',
                'order' => 2,
            ],
            [
                'name' => 'Hobi & DIY',
                'slug' => 'hobi-diy',
                'icon' => 'fa-solid fa-microchip',
                'description' => 'Komponen untuk proyek hobi dan DIY',
                'order' => 3,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
