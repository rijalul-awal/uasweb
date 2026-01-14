<?php

namespace Database\Seeders;

use App\Models\SleepJournal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SleepJournalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please run UserSeeder first.');
            return;
        }

        $qualities = ['Poor', 'Fair', 'Good', 'Excellent'];
        
        // Generate sleep journals for last 30 days
        for ($i = 30; $i >= 0; $i--) {
            foreach ($users->random(rand(1, $users->count())) as $user) {
                $sleepDate = Carbon::now()->subDays($i);
                
                // Random sleep time between 21:00 and 23:30
                $sleepHour = rand(21, 23);
                $sleepMinute = rand(0, 1) * 30;
                $sleepTime = sprintf('%02d:%02d', $sleepHour, $sleepMinute);
                
                // Random wake time between 05:00 and 08:30
                $wakeHour = rand(5, 8);
                $wakeMinute = rand(0, 1) * 30;
                $wakeTime = sprintf('%02d:%02d', $wakeHour, $wakeMinute);
                
                // Calculate duration
                $sleepDateTime = Carbon::parse($sleepDate->format('Y-m-d') . ' ' . $sleepTime);
                $wakeDateTime = Carbon::parse($sleepDate->format('Y-m-d') . ' ' . $wakeTime)->addDay();
                $durationMinutes = $sleepDateTime->diffInMinutes($wakeDateTime);
                
                SleepJournal::create([
                    'user_id' => $user->id,
                    'sleep_date' => $sleepDate->format('Y-m-d'),
                    'sleep_time' => $sleepTime,
                    'wake_time' => $wakeTime,
                    'duration_minutes' => $durationMinutes,
                    'quality' => $qualities[array_rand($qualities)],
                    'notes' => rand(0, 1) ? 'Slept well tonight. Feeling refreshed.' : null,
                ]);
            }
        }
        
        $this->command->info('Sleep journals seeded successfully!');
    }
}

