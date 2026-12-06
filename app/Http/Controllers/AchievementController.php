<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $achievements = Achievement::with([
            'userAchievements' => function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }
        ])->get();

        $unlockedCount = $achievements->filter(function ($achievement) {
            return $achievement->userAchievements->isNotEmpty();
        })->count();

        $totalBonusXp = $achievements->sum(function ($achievement) {
            return $achievement->userAchievements->isNotEmpty()
                ? $achievement->xp_reward
                : 0;
        });

        return view('achievements.index', compact(
            'achievements',
            'unlockedCount',
            'totalBonusXp'
        ));
    }
}
