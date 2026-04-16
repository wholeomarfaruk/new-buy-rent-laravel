<?php

namespace Database\Seeders;

use App\Models\AmenityCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AmenityCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


            AmenityCategory::create(['name' => 'Amenities', 'id' => 1]);
            AmenityCategory::create(['name' => 'View', 'id' => 2]);
            AmenityCategory::create(['name' => 'Furnishing', 'id' => 3]);
            AmenityCategory::create(['name' => 'Property', 'id' => 4]);
            AmenityCategory::create(['name' => 'Community Area', 'id' => 5]);

    }
}
