<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Kebaya Modern', 'description' => 'kebaya-modern'],
            ['name' => 'Kebaya Tradisional', 'description' => 'kebaya-tradisional'],
            ['name' => 'Kebaya Pengantin', 'description' => 'kebaya-pengantin'],
            ['name' => 'Kebaya Wisuda', 'description' => 'kebaya-wisuda'],
            ['name' => 'Kebaya Encim', 'description' => 'kebaya-encim'],
            ['name' => 'Kebaya Bali', 'description' => 'kebaya-bali'],
            ['name' => 'Kebaya Jawa', 'description' => 'kebaya-jawa'],
            ['name' => 'Kebaya Sunda', 'description' => 'kebaya-sunda'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}