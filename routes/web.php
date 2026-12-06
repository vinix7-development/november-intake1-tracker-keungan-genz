<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DebtController;
use App\Models\Debt;
use App\Models\DebtInstallment;
use App\Models\Transaction;
use App\Models\UserGamification;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    $user = auth()->user();

    $income = Transaction::where('user_id', $user->id)
        ->where('type', 'income')
        ->sum('amount');

    $expense = Transaction::where('user_id', $user->id)
        ->where('type', 'expense')
        ->sum('amount');

    $activeDebts = Debt::where('user_id', $user->id)
        ->whereIn('status', ['active', 'overdue'])
        ->get();

    $upcomingInstallments = DebtInstallment::whereHas('debt', function ($query) use ($user) {
        $query->where('user_id', $user->id);
    })
        ->whereIn('status', ['upcoming', 'overdue'])
        ->whereNull('paid_at')
        ->orderBy('due_date')
        ->take(5)
        ->get();

    $recentTransactions = Transaction::where('user_id', $user->id)
        ->with('category')
        ->orderByDesc('transaction_date')
        ->take(5)
        ->get();

    $totalDebt = 0;

    foreach ($activeDebts as $debt) {
        $paid = $debt->installments()->sum('paid_amount');
        $totalDebt += max(0, $debt->total_amount - $paid);
    }

    $gamification = UserGamification::firstOrCreate(
        ['user_id' => $user->id],
        ['total_xp' => 0, 'level' => 1]
    );

    return view('dashboard', compact(
        'income',
        'expense',
        'activeDebts',
        'totalDebt',
        'upcomingInstallments',
        'recentTransactions',
        'gamification'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('transactions', TransactionController::class)
    ->except(['show']);
    Route::resource('debts', DebtController::class)
    ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::post('/debt-installments/{installment}/pay', [DebtController::class, 'pay'])
    ->name('debt-installments.pay');
    Route::get('/reminders', [DebtController::class, 'reminders'])
    ->name('reminders.index');
    Route::get('/interest-calculator', function () {
    return view('calculator.index');
    })->name('calculator.index');
    Route::get('/achievements', [AchievementController::class, 'index'])
    ->name('achievements.index');
});

require __DIR__.'/auth.php';
