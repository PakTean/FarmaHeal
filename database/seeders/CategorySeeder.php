<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Analgesik & Antipiretik', 'slug' => 'analgesik-antipiretik', 'icon' => '💊'],
            ['name' => 'Obat Batuk & Pilek', 'slug' => 'obat-batuk-pilek', 'icon' => '🤧'],
            ['name' => 'Obat Pencernaan', 'slug' => 'obat-pencernaan', 'icon' => '🔄'],
            ['name' => 'Obat Alergi', 'slug' => 'obat-alergi', 'icon' => '🚫'],
            ['name' => 'Antihistamin', 'slug' => 'antihistamin', 'icon' => '🛡️'],
            ['name' => 'Vitamin & Mineral', 'slug' => 'vitamin-mineral', 'icon' => '✨'],
            ['name' => 'Suplemen Daya Tahan Tubuh', 'slug' => 'suplemen-daya-tahan', 'icon' => '💪'],
            ['name' => 'Obat Luar', 'slug' => 'obat-luar', 'icon' => '🩹'],
            ['name' => 'Oralit & Elektrolit', 'slug' => 'oralit-elektrolit', 'icon' => '💧'],
            ['name' => 'Suplemen Lambung', 'slug' => 'suplemen-lambung', 'icon' => '🫙'],
            ['name' => 'Obat Kulit', 'slug' => 'obat-kulit', 'icon' => '🧴'],
            ['name' => 'Obat Mata & Telinga', 'slug' => 'obat-mata-telinga', 'icon' => '👁️'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}