<?php
// database/seeders/CategorySeeder.php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Bahan Pokok', 'description' => 'Beras, tepung, mie, dll'],
            ['name' => 'Protein', 'description' => 'Daging, ikan, telur, tahu, tempe'],
            ['name' => 'Sayuran', 'description' => 'Bayam, kangkung, wortel, dll'],
            ['name' => 'Buah-buahan', 'description' => 'Pisang, apel, jeruk, dll'],
            ['name' => 'Bumbu & Rempah', 'description' => 'Garam, gula, bawang, cabai'],
            ['name' => 'Minyak & Lemak', 'description' => 'Minyak goreng, mentega'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}