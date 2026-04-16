<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\AmenityCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $amenities = [
        ['name' => 'Balcony', 'category_id' => 1, 'icon' => 'fa fa-pallet'],
        ['name' => 'Central A/C', 'category_id' => 1, 'icon' => 'fa fa-snowflake'],
        ['name' => 'Swimming Pool', 'category_id' => 1, 'icon' => 'fa fa-person-swimming'],
        ['name' => 'Water Fountain', 'category_id' => 1, 'icon' => 'fa fa-water'],
        ['name' => 'Main Street', 'category_id' => 2, 'icon' => 'fa fa-road'],
        ['name' => 'Side Street', 'category_id' => 2, 'icon' => 'fa fa-road'],
        ['name' => 'Sea View', 'category_id' => 2, 'icon' => 'fa fa-water'],
        ['name' => 'Garden View', 'category_id' => 2, 'icon' => 'fa fa-tree'],
        ['name' => 'Furnished', 'category_id' => 3, 'icon' => 'fa fa-couch'],
        ['name' => 'Unfurnished', 'category_id' => 3, 'icon' => 'fa fa-couch'],
        ['name' => 'Built in Wardrobes', 'category_id' => 4, 'icon' => 'fa fa-table-cells-large'],
        ['name' => 'Kitchen Appliance', 'category_id' => 4, 'icon' => 'fa fa-kitchen-set'],
        ['name' => 'Gym', 'category_id' => 4, 'icon' => 'fa fa-dumbbell'],
        ['name' => 'Jacuzzi', 'category_id' => 4, 'icon' => 'fa fa-bath'],
        ['name' => 'Walk-in Shopping Mall', 'category_id' => 4, 'icon' => 'fa fa-person-walking-luggage'],
        ['name' => 'Children\'s Play Garden', 'category_id' => 5, 'icon' => 'fa fa-child'],
        ['name' => 'Parking', 'category_id' => 5, 'icon' => 'fa fa-car'],
        ['name' => 'Security', 'category_id' => 5, 'icon' => 'fa fa-shield-alt'],
        ['name' => 'Shared Exercise Area', 'category_id' => 5, 'icon' => 'fa fa-dumbbell'],
        ['name' => 'Barbeque Area', 'category_id' => 5, 'icon' => 'fa fa-fire'],
        ['name' => 'Swimming Pool Facilities', 'category_id' => 5, 'icon' => 'fa fa-swimming-pool'],
    ];

    foreach ($amenities as $amenity) {
        $categoryModel = AmenityCategory::find($amenity['category_id']); // Using category_id instead of name

        if ($categoryModel) {
            Amenity::create([
                'name' => $amenity['name'],
                'category_id' => $categoryModel->id,
                'icon' => $amenity['icon']
            ]);
        }
    }
}

}
