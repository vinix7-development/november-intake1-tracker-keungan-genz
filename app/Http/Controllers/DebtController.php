<?php

namespace App\Http\Controllers;

use App\Services\GamificationService;
use App\Models\Achievement;
use App\Models\UserAchievement;
use App\Models\Debt;
use App\Models\DebtInstallment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{
    public function index()
    {
        $userDebts = Debt::where('user_id', auth()->id())
            ->with('installments')
            ->get();

        foreach ($userDebts as $debt) {
            $debt->installments()
                ->where('status', 'upcoming')
                ->whereDate('due_date', '<', today())
                ->whereNull('paid_at')
                ->update(['status' => 'overdue']);

            if ($debt->status !== 'paid') {
                $hasOverdue = $debt->installments()
                    ->where('status', 'overdue')
                    ->exists();

                $debt->update([
                    'status' => $hasOverdue ? 'overdue' : 'active',
                ]);
            }
        }

        $totalRemaining = 0;

        foreach ($userDebts as $debt) {
            $paid = $debt->installments()->sum('paid_amount');
            $totalRemaining += max(0, $debt->total_amount - $paid);
        }

        $activeCount = $userDebts->whereIn('status', ['active', 'overdue'])->count();

        $debts = Debt::where('user_id', auth()->id())
            ->with('installments')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('debts.index', compact(
            'debts',
            'totalRemaining',
            'activeCount'
        ));
    }

    public function create()
    {
        return view('debts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'provider_name' => ['required', 'string', 'max:255'],
            'debt_name' => ['nullable', 'string', 'max:255'],
            'principal' => ['required', 'integer', 'min:1'],
            'interest_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'tenor_months' => ['required', 'integer', 'min:1', 'max:60'],
            'start_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated) {
            $principal = (int) $validated['principal'];
            $rate = (float) $validated['interest_rate'];
            $tenor = (int) $validated['tenor_months'];

            // Perhitungan bunga flat.
            $totalInterest = (int) round(
                $principal * ($rate / 100) * $tenor
            );

            $totalAmount = $principal + $totalInterest;

            $debt = Debt::create([
                'user_id' => auth()->id(),
                'provider_name' => $validated['provider_name'],
                'debt_name' => $validated['debt_name'],
                'principal' => $principal,
                'interest_rate' => $rate,
                'tenor_months' => $tenor,
                'total_interest' => $totalInterest,
                'total_amount' => $totalAmount,
                'start_date' => $validated['start_date'],
                'status' => 'active',
            ]);

            // Bagi total kewajiban agar jumlah seluruh cicilan
            // selalu sama persis dengan total_amount.
            $baseAmount = intdiv($totalAmount, $tenor);
            $remainder = $totalAmount % $tenor;

            $startDate = \Carbon\Carbon::parse($validated['start_date']);

            for ($i = 1; $i <= $tenor; $i++) {
                $installmentAmount = $baseAmount
                    + ($i <= $remainder ? 1 : 0);

                DebtInstallment::create([
                    'debt_id' => $debt->id,
                    'installment_number' => $i,
                    'installment_amount' => $installmentAmount,
                    'paid_amount' => 0,
                    'due_date' => $startDate->copy()
                        ->addMonthsNoOverflow($i)
                        ->toDateString(),
                    'status' => 'upcoming',
                ]);
            }
        });

        return redirect()
            ->route('debts.index')
            ->with('success', 'Utang dan jadwal cicilan berhasil ditambahkan!');
    }

    public function show(Debt $debt)
    {
        abort_unless($debt->user_id === auth()->id(), 403);

        $debt->load([
            'installments' => fn ($query) => $query->orderBy('installment_number'),
        ]);

        $paidAmount = $debt->installments->sum('paid_amount');
        $remaining = max(0, $debt->total_amount - $paidAmount);

        return view('debts.show', compact(
            'debt',
            'paidAmount',
            'remaining'
        ));
    }

    public function pay(
    DebtInstallment $installment,
    GamificationService $gamification
    ) {
        $debt = $installment->debt;

        abort_unless($debt->user_id === auth()->id(), 403);

        if ($installment->status === 'paid') {
            return back()->with('error', 'Cicilan ini sudah dibayar.');
        }

        // Cek apakah pembayaran tepat waktu
        $isOnTime = \Illuminate\Support\Carbon::parse(
            $installment->due_date
        )->greaterThanOrEqualTo(today());

        DB::transaction(function () use ($installment, $debt) {
            $installment->update([
                'paid_amount' => $installment->installment_amount,
                'paid_at' => today(),
                'status' => 'paid',
            ]);

            $allPaid = $debt->installments()
                ->where('status', '!=', 'paid')
                ->doesntExist();

            if ($allPaid) {
                $debt->update(['status' => 'paid']);
            } else {
                $hasOverdue = $debt->installments()
                    ->where('status', 'overdue')
                    ->exists();

                $debt->update([
                    'status' => $hasOverdue ? 'overdue' : 'active',
                ]);
            }
        });

        $user = auth()->user();
        $xp = 0;

        // Simpan level sebelum XP pembayaran dan achievement diberikan.
        $oldLevel = $gamification->getLevel($user);

        // XP pembayaran tepat waktu
        if ($isOnTime) {
            $xp = 25;
            $gamification->awardXp($user, $xp);
        }

        // Hitung total cicilan yang sudah dibayar
        $paidCount = DebtInstallment::whereHas('debt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('status', 'paid')->count();

        $achievementNames = [];

        if ($paidCount >= 1) {
            $achievementNames[] = 'First Payment';
        }

        if ($paidCount >= 5) {
            $achievementNames[] = 'Responsible Payer';
        }

        $unlockedAchievements = [];

        foreach ($achievementNames as $name) {
            $achievement = Achievement::where('name', $name)->first();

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

        $newLevel = $gamification->getLevel($user);

        $levelUp = $newLevel > $oldLevel
            ? ['level' => $newLevel]
            : null;

        $successMessage = $isOnTime
            ? 'Pembayaran cicilan berhasil! Kamu mendapatkan 25 XP.'
            : 'Pembayaran cicilan berhasil dicatat. Tidak ada bonus XP karena melewati jatuh tempo.';

        return back()
            ->with('success', $successMessage)
            ->with('unlocked_achievements', $unlockedAchievements)
            ->with('level_up', $levelUp);
    }

    public function destroy(Debt $debt)
    {
        abort_unless($debt->user_id === auth()->id(), 403);

        $debt->delete();

        return redirect()
            ->route('debts.index')
            ->with('success', 'Data utang berhasil dihapus.');
    }

    public function reminders()
    {
        $userId = auth()->id();

        // Perbarui status cicilan yang melewati jatuh tempo.
        DebtInstallment::whereHas('debt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'upcoming')
            ->whereDate('due_date', '<', today())
            ->whereNull('paid_at')
            ->update(['status' => 'overdue']);

        $installments = DebtInstallment::whereHas('debt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->with('debt')
            ->where('status', '!=', 'paid')
            ->whereNull('paid_at')
            ->orderBy('due_date')
            ->get();

        $overdueCount = $installments->filter(
            fn ($item) => $item->due_date->lt(today())
        )->count();

        $todayCount = $installments->filter(
            fn ($item) => $item->due_date->isToday()
        )->count();

        $upcomingCount = $installments->filter(
            fn ($item) => $item->due_date->gt(today())
        )->count();

        $totalUnpaid = $installments->sum(
            fn ($item) => max(0, $item->installment_amount - $item->paid_amount)
        );

        return view('reminders.index', compact(
            'installments',
            'overdueCount',
            'todayCount',
            'upcomingCount',
            'totalUnpaid'
        ));
    }

    public function edit(Debt $debt)
    {
        abort_if($debt->user_id !== auth()->id(), 403);

        $debt->load('installments');

        $hasPaidInstallments = $debt->installments->contains(
            fn ($installment) => $installment->paid_at !== null
        );

        return view('debts.edit', compact(
            'debt',
            'hasPaidInstallments'
        ));
    }

    public function update(Request $request, Debt $debt)
    {
        abort_if($debt->user_id !== auth()->id(), 403);

        $hasPaidInstallments = $debt->installments()
            ->whereNotNull('paid_at')
            ->exists();

        $rules = [
            'provider_name' => 'required|string|max:255',
            'debt_name' => 'nullable|string|max:255',
        ];

        if (! $hasPaidInstallments) {
            $rules += [
                'principal' => 'required|integer|min:1',
                'interest_rate' => 'required|numeric|min:0|max:100',
                'tenor_months' => 'required|integer|min:1|max:60',
                'start_date' => 'required|date',
            ];
        }

        $validated = $request->validate($rules);

        \Illuminate\Support\Facades\DB::transaction(function () use (
            $debt,
            $validated,
            $hasPaidInstallments
        ) {
            $debt->provider_name = $validated['provider_name'];
            $debt->debt_name = $validated['debt_name'] ?? null;

            // Jika sudah ada cicilan dibayar, hanya nama yang boleh diubah.
            if ($hasPaidInstallments) {
                $debt->save();
                return;
            }

            $principal = (int) $validated['principal'];
            $interestRate = (float) $validated['interest_rate'];
            $tenor = (int) $validated['tenor_months'];

            $totalInterest = (int) round(
                $principal * ($interestRate / 100) * $tenor
            );

            $totalAmount = $principal + $totalInterest;

            $debt->principal = $principal;
            $debt->interest_rate = $interestRate;
            $debt->tenor_months = $tenor;
            $debt->total_interest = $totalInterest;
            $debt->total_amount = $totalAmount;
            $debt->start_date = $validated['start_date'];
            $debt->status = 'active';
            $debt->save();

            // Jadwal lama dihapus hanya jika belum ada pembayaran.
            $debt->installments()->delete();

            $baseInstallment = intdiv($totalAmount, $tenor);
            $remainder = $totalAmount % $tenor;

            $startDate = \Illuminate\Support\Carbon::parse(
                $validated['start_date']
            );

            for ($i = 1; $i <= $tenor; $i++) {
                $installmentAmount = $baseInstallment
                    + ($i <= $remainder ? 1 : 0);

                $debt->installments()->create([
                    'installment_number' => $i,
                    'installment_amount' => $installmentAmount,
                    'paid_amount' => 0,
                    'due_date' => $startDate->copy()->addMonthsNoOverflow($i),
                    'paid_at' => null,
                    'status' => 'upcoming',
                ]);
            }
        });

        return redirect()
            ->route('debts.show', $debt)
            ->with('success', 'Data utang berhasil diperbarui!');
    }
}
