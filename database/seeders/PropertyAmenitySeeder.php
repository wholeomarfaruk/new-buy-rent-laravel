<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Property;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertyAmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all properties and amenities (category_id is already included in amenities)
        $properties = Property::all();
        $amenities = Amenity::all()->pluck('id')->toArray();

        // Ensure there are enough amenities to select from
        $minAmenities = 2; // Minimum number of amenities to attach
        $maxAmenities = 5; // Maximum number of amenities to attach
        $totalAmenities = count($amenities);

        // Adjust maxAmenities if there are fewer amenities than requested
        if ($totalAmenities < $maxAmenities) {
            $maxAmenities = $totalAmenities;
        }

        // Attach random amenities to each property
        foreach ($properties as $property) {
            // Shuffle amenities array
            shuffle($amenities);

            // Select a random number of amenities to attach
            $numAmenities = rand($minAmenities, $maxAmenities);

            // Get a subset of amenities to attach
            $selectedAmenities = array_slice($amenities, 0, $numAmenities);

            // Attach amenities to the property
            $property->amenities()->attach($selectedAmenities);
        }
    }

}
