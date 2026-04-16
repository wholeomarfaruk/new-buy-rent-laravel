<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use App\Enums\LocationStatus;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::create([
            'name' => 'Minneapolis',
            'slug' => 'minneapolis',
            'country_id' => 1,
            'status' => LocationStatus::ACTIVE->value,
            // Add other fields as required
        ]);
    }
}
