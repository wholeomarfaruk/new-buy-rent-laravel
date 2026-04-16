<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Enums\LocationStatus;
class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        Country::create([
            'name' => 'USA',
            'slug' => 'usa',
            'status' => LocationStatus::ACTIVE->value,
            // Add other fields as required
        ]);

    }
}
