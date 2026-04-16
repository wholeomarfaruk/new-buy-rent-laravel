<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminSeeder::class,
            UserSeeder::class,
            PlanSeeder::class,
            AgencySeeder::class,
            AgentSeeder::class,
            CategorySeeder::class,
            CountrySeeder::class,
            CitySeeder::class,
            AreaSeeder::class,
            LanguageSeeder::class,
            PropertySeeder::class,
            AmenityCategorySeeder::class,
            AmenitySeeder::class,
            PropertyAmenitySeeder::class,
            EnquiriesSeeder::class,
            WebsiteSeeder::class,

        ]);
    }
}
