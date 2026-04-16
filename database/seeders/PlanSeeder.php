<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Basic Plan',
                'type' => 'monthly',
                'price' => 9.99,
                'duration' => 30, // days
                'allowed_listings' => 10,
                'allowed_featured_listings' => 2,
                'allowed_agents' => 1,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Standard Plan',
                'type' => 'monthly',
                'price' => 19.99,
                'duration' => 30, // days
                'allowed_listings' => 25,
                'allowed_featured_listings' => 5,
                'allowed_agents' => 3,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Premium Plan',
                'type' => 'yearly',
                'price' => 199.99,
                'duration' => 365, // days
                'allowed_listings' => 100,
                'allowed_featured_listings' => 20,
                'allowed_agents' => 10,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Enterprise Plan',
                'type' => 'yearly',
                'price' => 499.99,
                'duration' => 365, // days
                'allowed_listings' => 500,
                'allowed_featured_listings' => 100,
                'allowed_agents' => 50,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
