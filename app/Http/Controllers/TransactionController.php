<?php

namespace App\Http\Controllers;

use App\Services\GamificationService;
use App\Models\Achievement;
use App\Models\UserAchievement;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    private function createDefaultCategories(): void
    {
        $userId = auth()->id();

        $categories = [
            'income' => ['Gaji', 'Uang Saku', 'Bonus', 'Hadiah', 'Lainnya'],
            'expense' => ['Makanan', 'Transportasi', 'Belanja', 'Tagihan', 'Hiburan', 'Kesehatan', 'Pendidikan', 'Lainnya'],
        ];

        foreach ($categories as $type => $names) {
            foreach ($names as $name) {
                Category::firstOrCreate([
                    'user_id' => $userId,
                    'name' => $name,
                    'type' => $type,
                ]);
            }
        }
    }

    public function index()
    {
        $this->createDefaultCategories();

        $transactions = Transaction::where('user_id', auth()->id())
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->paginate(10);

        $income = Transaction::where('user_id', auth()->id())
            ->where('type', 'income')
            ->sum('amount');

        $expense = Transaction::where('user_id', auth()->id())
            ->where('type', 'expense')
            ->sum('amount');

        return view('transactions.index', compact(
            'transactions',
            'income',
            'expense'
        ));
    }

    public function create()
    {
        $this->createDefaultCategories();

        $categories = Category::where('user_id', auth()->id())
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request, GamificationService $gamification)
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->where('user_id', auth()->id())
                    ->where('type', $request->input('type')),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
        ]);

        $validated['user_id'] = auth()->id();

            Transaction::create($validated);

            // Berikan XP untuk transaksi baru
            $transactionCount = Transaction::where('user_id', auth()->id())->count();

            $xp = $transactionCount === 1 ? 10 : 5;

            $user = auth()->user();

            // Simpan level sebelum seluruh XP diberikan
            $oldLevel = $gamification->getLevel($user);

            // XP transaksi
            $gamification->awardXp($user, $xp);

            // Periksa dan berikan bonus achievement
            $unlockedAchievements = $this->checkTransactionAchievements(
                $user,
                $gamification
            );

            // Periksa level setelah seluruh XP diberikan
            $newLevel = $gamification->getLevel($user);

            $levelUp = $newLevel > $oldLevel
                ? ['level' => $newLevel]
                : null;

            return redirect()
                ->route('transactions.index')
                ->with('success', 'Transaksi berhasil ditambahkan! Kamu mendapatkan ' . $xp . ' XP!')
                ->with('unlocked_achievements', $unlockedAchievements)
                ->with('level_up', $levelUp);
    }

    public function edit(Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        $this->createDefaultCategories();

        $categories = Category::where('user_id', auth()->id())
            ->orderBy('name')
            ->get();

        return view('transactions.edit', compact(
            'transaction',
            'categories'
        ));
    }

    public function update(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')
                    ->where('user_id', auth()->id())
                    ->where('type', $request->input('type')),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
        ]);

        $transaction->update($validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

    private function checkTransactionAchievements($user, GamificationService $gamification)
    {
        $transactionCount = Transaction::where('user_id', $user->id)->count();

        $achievements = [];

        if ($transactionCount >= 1) {
            $achievements[] = 'First Step';
        }

        if ($transactionCount >= 10) {
            $achievements[] = 'Consistent Recorder';
        }

        $unlockedAchievements = [];

        foreach ($achievements as $achievementName) {
            $achievement = Achievement::where('name', $achievementName)->first();

            if (!$achievement) {
                continue;
            }

            $userAchievement = UserAchievement::firstOrCreate([
                'user_id' => $user->id,
                'achievement_id' => $achievement->id,
            ]);

            if ($userAchievement->wasRecentlyCreated) {
                $gamification->awardXp($user, $achievement->xp_reward);

                $unlockedAchievements[] = [
                    'name' => $achievement->name,
                    'description' => $achievement->description,
                    'xp_reward' => $achievement->xp_reward,
                ];
            }
        }

        return $unlockedAchievements;
    }
}
