<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Tournament;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'phone' => '01234567890',
            'password' => bcrypt('password'),
            'game_id' => 'AdminPlayer',
            'role' => 'admin',
            'is_verified' => true,
            'is_banned' => false,
        ]);

        $admin->wallet()->create(['balance' => 10000]);

        // Create regular test user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@test.com',
            'phone' => '01234567891',
            'password' => bcrypt('password'),
            'game_id' => 'TestPlayer',
            'role' => 'player',
            'is_verified' => true,
            'is_banned' => false,
        ]);

        $user->wallet()->create(['balance' => 1000]);

        // Create sample tournament
        Tournament::create([
            'name' => 'PUBG Mobile Championship',
            'game' => 'PUBG Mobile',
            'entry_fee' => 50,
            'prize_pool' => 5000,
            'max_slots' => 100,
            'start_date' => now()->addDays(7),
            'status' => 'upcoming',
            'rules' => 'Standard PUBG Mobile rules apply.',
            'created_by' => $admin->id,
        ]);

        Tournament::create([
            'name' => 'Free Fire Tournament',
            'game' => 'Free Fire',
            'entry_fee' => 30,
            'prize_pool' => 3000,
            'max_slots' => 50,
            'start_date' => now()->addDays(3),
            'status' => 'upcoming',
            'rules' => 'Standard Free Fire rules apply.',
            'created_by' => $admin->id,
        ]);
    }
}
