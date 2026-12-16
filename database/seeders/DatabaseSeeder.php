<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Director (Admin)
        User::create([
            'name'      => 'Director Admin',
            'email'     => 'director@stockpilot.local',
            'password'  => Hash::make('StockPilot2026!'),
            'role'      => 'director',
            'is_active' => true,
        ]);

        // Officer
        User::create([
            'name'      => 'Sample Officer',
            'email'     => 'officer@stockpilot.local',
            'password'  => Hash::make('StockPilot2026!'),
            'role'      => 'officer',
            'is_active' => true,
        ]);

        // Member / Borrower
        User::create([
            'name'      => 'Juan Santos',
            'email'     => 'member@stockpilot.local',
            'password'  => Hash::make('StockPilot2026!'),
            'role'      => 'member',
            'is_active' => true,
        ]);

        // Adviser
        User::create([
            'name'      => 'Adviser Reviewer',
            'email'     => 'adviser@stockpilot.local',
            'password'  => Hash::make('StockPilot2026!'),
            'role'      => 'adviser',
            'is_active' => true,
        ]);

        $this->call(ItemSeeder::class);
    }
}
