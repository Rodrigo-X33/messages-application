<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Tecnología', 'description' => 'Posts sobre tecnología y gadgets'],
            ['name' => 'Deportes', 'description' => 'Noticias y análisis deportivos'],
            ['name' => 'Ciencia', 'description' => 'Descubrimientos científicos y avances'],
            ['name' => 'Entretenimiento', 'description' => 'Películas, música y cultura pop'],
            ['name' => 'Salud', 'description' => 'Consejos de salud y bienestar'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}