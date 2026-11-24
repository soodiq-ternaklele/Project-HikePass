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
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Aris Setiawan',
                'password' => 'password',
            ],
        );

        $this->call([
            JalurSeeder::class,
            TicketSeeder::class,
        ]);
    }
}
