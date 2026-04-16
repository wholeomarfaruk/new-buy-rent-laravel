<?php

namespace Database\Seeders;

use App\Models\Agent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agents = [
            [
                'user_id' => 6,
                'name' => 'Faruk',
                'phone_number' => '01684285963',
                'email' => 'only1faruk84@gmail.com',
                'country' => 'Bangladesh',
                'state' => 'Dhaka',
                'city' => 'Dhaka',
                'address' => null,
                'bio' => null,
                'photo' => '67a953b70bcea_1733726151409_1733380222008.jpg',
                'status' => 1,
                'top_agent' => 0,
                'created_at' => '2025-02-10 01:17:43',
                'updated_at' => '2025-02-16 00:12:30',
                'agency_id' => 1, // Related to agency Hex Code IT
            ],
            [
                'user_id' => 7,
                'name' => 'John Doe',
                'phone_number' => '01712345678',
                'email' => 'agent2@example.com',
                'country' => 'Bangladesh',
                'state' => 'Dhaka',
                'city' => 'Dhaka',
                'address' => '123 Main Street, Dhaka',
                'bio' => 'Experienced real estate agent.',
                'photo' => 'john-doe.jpg',
                'status' => 1,
                'top_agent' => 1,
                'created_at' => '2025-01-15 10:00:00',
                'updated_at' => '2025-02-16 00:12:30',
                'agency_id' => 2, // Related to Skyline Realty
            ],
            
        ];

        foreach ($agents as $agent) {
            Agent::create($agent);
        }
    }
}
