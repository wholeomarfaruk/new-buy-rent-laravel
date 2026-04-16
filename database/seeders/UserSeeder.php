<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'id' => 3,
                'name' => 'Omar Faruk 23',
                'email' => 'ofaruk936@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('password'),
                'remember_token' => null,
                'created_at' => '2025-02-10 01:12:28',
                'updated_at' => '2025-02-15 19:46:52',
                'role_id' => 2, // Agency role
            ],
            [
                'id' => 6,
                'name' => 'Faruk',
                'email' => 'only1faruk84@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('password'),
                'remember_token' => null,
                'created_at' => '2025-02-10 01:17:43',
                'updated_at' => '2025-02-10 01:17:43',
                'role_id' => 3, // Agent role
            ],
            [
                'id' => 4,
                'name' => 'David Johnson',
                'email' => 'agency2@example.com',
                'password' => Hash::make('password'),
                'role_id' => 2, // Agency role
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => 7,
                'name' => 'John Doe',
                'email' => 'agent2@example.com',
                'password' => Hash::make('password123'), // Hashed password
                'role_id' => 3, // Agent role
                'created_at' => '2025-01-15 10:00:00',
                'updated_at' => '2025-02-16 00:12:30',
            ],
           
        ];

        foreach ($users as $user) {
            $user = User::create($user);
            $role = Role::where('id', $user->role_id)->first();
            $user->assignRole($role->name);
        }
    }
}
