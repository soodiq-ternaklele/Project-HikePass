<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Member default
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Aris Setiawan',
                'role' => 'member',
                'password' => 'password',
            ],
        );

        // Admin default
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin PresidentKu',
                'role' => 'admin',
                'password' => 'password',
            ],
        );

        $this->call([
            JalurSeeder::class,
            TicketSeeder::class,
            ProgramSeeder::class,
        ]);
    }
}
