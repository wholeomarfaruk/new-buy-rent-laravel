<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AgencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agency = Role::where('name', 'agency')->first();

        // $user = User::factory()->create([
        //     'name' => 'Agency1',
        //     'email' => 'agency1@example.com',
        //     'role_id' => $agency->id
        // ]);

        // $user->assignRole($agency->name);
        $agencies = [
            [
                'user_id' => 3,
                'agency_name' => 'Hex Code IT',
                'contact_person_first_name' => 'Omar',
                'contact_person_last_name' => 'Faruk',
                'phone_number' => '01684285963',
                'whatsapp_number' => null,
                'email' => 'ofaruk936@gmail.com',
                'description' => null,
                'image' => null,
                'number_of_listing' => 50,
                'country' => 'Bangladesh',
                'state' => null,
                'city' => 'Dhaka',
                'address' => null,
                'status' => 'active',
                'plan_id' => 1,
                'plan_started_at' => '2025-02-10 01:12:28',
                'plan_expired_at' => '2025-05-10 01:12:28',
                'approved_at' => null,
                'created_at' => '2025-02-10 01:10:30',
                'updated_at' => '2025-02-15 05:35:32',
            ],
            [
                'user_id' => 4,
                'agency_name' => 'Skyline Realty',
                'contact_person_first_name' => 'John',
                'contact_person_last_name' => 'Doe',
                'phone_number' => '01712345678',
                'whatsapp_number' => '01712345678',
                'email' => 'agency2@example.com',
                'description' => 'A trusted real estate agency in Dhaka.',
                'image' => 'skyline-realty.jpg',
                'number_of_listing' => 80,
                'country' => 'Bangladesh',
                'state' => null,
                'city' => 'Dhaka',
                'address' => '123 Main Street, Dhaka',
                'status' => 'active',
                'plan_id' => 2,
                'plan_started_at' => '2025-01-01 00:00:00',
                'plan_expired_at' => '2025-06-01 00:00:00',
                'approved_at' => '2025-01-02 12:00:00',
                'created_at' => '2025-01-01 00:00:00',
                'updated_at' => '2025-02-15 05:35:32',
            ],
            [
                'user_id' => null,
                'agency_name' => 'Elite Homes',
                'contact_person_first_name' => 'Alice',
                'contact_person_last_name' => 'Smith',
                'phone_number' => '01987654321',
                'whatsapp_number' => '01987654321',
                'email' => 'agency3@example.com',
                'description' => 'Providing luxury properties across Bangladesh.',
                'image' => 'elite-homes.jpg',
                'number_of_listing' => 120,
                'country' => 'Bangladesh',
                'state' => null,
                'city' => 'Chittagong',
                'address' => '456 Ocean View Road, Chittagong',
                'status' => 'pending',
                'plan_id' => 3,
                'plan_started_at' => '2025-03-01 00:00:00',
                'plan_expired_at' => '2025-09-01 00:00:00',
                'approved_at' => null,
                'created_at' => '2025-03-01 00:00:00',
                'updated_at' => '2025-03-10 10:20:30',
            ],
        ];

        foreach ($agencies as $agency) {
            Agency::create($agency);
        }
    }
}
