<?php

namespace Database\Seeders;

use App\Models\Enquiries;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnquiriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Enquiries::create([
            'agency_id' => 1,
            'agent_id' => 1,
            'property_id' => null,
            'name' => 'John Doe',
            'phone' => '1234567890',
            'email' => 'john.doe@example.com',
            'subject' => 'Subject Example',
            'message' => 'This is a sample message.',
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Enquiries::create([
            'agency_id' => 1,
            'agent_id' => 1,
            'property_id' => 1,
            'name' => 'Jane Doe',
            'phone' => '1234567891',
            'email' => 'jane.doe@example.com',
            'subject' => 'Subject Example',
            'message' => 'This is another sample message.',
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Enquiries::create([
            'agency_id' => 1,
            'agent_id' => 1,
            'property_id' => 1,
            'name' => 'Bob Smith',
            'phone' => '1234567892',
            'email' => 'bob.smith@example.com',
            'subject' => 'Subject Example',
            'message' => 'This is a third sample message.',
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Enquiries::create([
            'agency_id' => 1,
            'agent_id' => 1,
            'property_id' => 1,
            'name' => 'Bob Smith',
            'phone' => '1234567892',
            'email' => 'bob.smith@example.com',
            'subject' => 'Subject Example',
            'message' => 'This is a third sample message.',
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Enquiries::create([
            'agency_id' => 1,
            'agent_id' => 1,
            'property_id' => 1,
            'name' => 'Bob Smith',
            'phone' => '1234567892',
            'email' => 'bob.smith@example.com',
            'subject' => 'Subject Example',
            'message' => 'This is a third sample message.',
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Enquiries::create([
            'agency_id' => 1,
            'agent_id' => 1,
            'property_id' => 1,
            'name' => 'Bob Smith',
            'phone' => '1234567892',
            'email' => 'bob.smith@example.com',
            'subject' => 'Subject Example',
            'message' => 'This is a third sample message.',
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Enquiries::create([
            'agency_id' => 1,
            'agent_id' => 1,
            'property_id' => 1,
            'name' => 'Bob Smith',
            'phone' => '1234567892',
            'email' => 'bob.smith@example.com',
            'subject' => 'Subject Example',
            'message' => 'This is a third sample message.',
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
