<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Residential', 'slug' => 'residential', 'arabic_name' => 'سكني', 'somali_name' => 'Dagaha Qoysaska', 'status' => 1],
            ['name' => 'Commercial', 'slug' => 'commercial', 'arabic_name' => 'تجاري', 'somali_name' => 'Dagaha Ganacsiga', 'status' => 1],
            ['name' => 'Hotels', 'slug' => 'hotels', 'arabic_name' => 'الفنادق', 'somali_name' => 'Hoteelada', 'status' => 1],
            ['name' => 'New Developments', 'slug' => 'new-developments', 'arabic_name' => 'التطورات الجديدة', 'somali_name' => 'Horumarinta Cusub', 'status' => 1],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
