<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Enums\LocationStatus;
class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Area::create([
            'name' => 'Minnesota city centre',
            'slug' => 'minnesota-city-centre',
            'country_id' => 1,
            'city_id' => 1,
            'status' => LocationStatus::ACTIVE->value,
            // Add other fields as required
        ]);
    }
}
