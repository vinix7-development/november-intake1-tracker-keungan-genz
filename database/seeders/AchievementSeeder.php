<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            [
                'name' => 'First Step',
                'description' => 'Berhasil mencatat transaksi pertama.',
                'xp_reward' => 20,
            ],
            [
                'name' => 'Consistent Recorder',
                'description' => 'Berhasil mencatat 10 transaksi.',
                'xp_reward' => 50,
            ],
            [
                'name' => 'First Payment',
                'description' => 'Berhasil menyelesaikan cicilan pertama.',
                'xp_reward' => 30,
            ],
            [
                'name' => 'Responsible Payer',
                'description' => 'Berhasil menyelesaikan 5 cicilan.',
                'xp_reward' => 75,
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['name' => $achievement['name']],
                $achievement
            );
        }
    }
}
