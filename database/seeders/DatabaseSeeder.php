<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User test untuk login
        $hashedPassword = bcrypt('password123');
        User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => $hashedPassword,
            'hashed_password' => $hashedPassword,
        ]);

        // User tambahan
        $hashedPassword2 = bcrypt('password123');
        User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => $hashedPassword2,
            'hashed_password' => $hashedPassword2,
        ]);

        // Generate additional users
        User::factory(5)->create();

        // Seed sleep journals
        $this->call(SleepJournalSeeder::class);
    }
}
