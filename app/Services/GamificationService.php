<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserGamification;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public function awardXp(User $user, int $xp): array
    {
        if ($xp <= 0) {
            return [
                'xp_gained' => 0,
                'old_level' => null,
                'new_level' => null,
                'leveled_up' => false,
            ];
        }

        return DB::transaction(function () use ($user, $xp) {
            $gamification = UserGamification::firstOrCreate(
                ['user_id' => $user->id],
                ['total_xp' => 0, 'level' => 1]
            );

            $gamification = UserGamification::whereKey($gamification->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldLevel = $gamification->level;

            $gamification->total_xp += $xp;

            // Setiap 100 XP menaikkan satu level.
            $gamification->level = intdiv(
                $gamification->total_xp,
                100
            ) + 1;

            $gamification->save();

            return [
                'xp_gained' => $xp,
                'old_level' => $oldLevel,
                'new_level' => $gamification->level,
                'leveled_up' => $gamification->level > $oldLevel,
            ];
        });
    }

    public function getLevel(User $user): int
    {
        $gamification = UserGamification::firstOrCreate(
            ['user_id' => $user->id],
            ['total_xp' => 0, 'level' => 1]
        );

        return $gamification->level;
    }
}
