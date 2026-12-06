<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-bold text-purple-900">
                Dashboard FinQuest
            </h2>
            <p class="text-sm text-gray-500">
                Yuk, pantau kondisi keuanganmu hari ini!
            </p>
        </div>
    </x-slot>

    <style>
        .fq-dashboard {
            color: #403653;
        }

        .fq-card {
            background: white;
            border: 1px solid #eee8f7;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(80, 55, 120, .04);
        }

        .fq-label {
            color: #898096;
            font-size: 13px;
            font-weight: 600;
        }

        .fq-value {
            font-size: 25px;
            font-weight: 800;
            margin-top: 8px;
        }

        .fq-purple { background: #f0eaff; }
        .fq-pink { background: #fff0f5; }
        .fq-green { background: #e9f9f1; }
        .fq-orange { background: #fff4e8; }

        .fq-section-title {
            font-size: 17px;
            font-weight: 800;
            color: #493b60;
        }

        .fq-link {
            color: #8762c7;
            font-size: 13px;
            font-weight: 700;
        }
    </style>

    <div class="py-8 fq-dashboard">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-7">
                <p class="text-sm text-gray-500">Selamat datang kembali,</p>
                <h1 class="text-2xl font-extrabold text-purple-900">
                    {{ Auth::user()->name }} 👋
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Satu langkah kecil hari ini untuk keuangan yang lebih sehat.
                </p>
            </div>

            <!-- Akses Fitur -->
            <div class="mb-7">
                <h3 class="text-lg font-extrabold text-purple-900 mb-3">
                    Akses Fitur ✨
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    <!-- Financial Tracker -->
                    <a href="{{ route('transactions.index') }}"
                    class="group flex items-center gap-3 rounded-2xl border border-purple-100 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-purple-100 text-3xl">
                            💸
                        </div>

                        <div class="flex-1">
                            <h4 class="font-extrabold text-purple-900">
                                Financial Tracker
                            </h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Catat pemasukan dan pengeluaranmu.
                            </p>
                        </div>

                        <span class="text-xl text-purple-400 transition group-hover:translate-x-1">
                            →
                        </span>
                    </a>

                    <!-- Debt / PayLater Tracker -->
                    <a href="{{ route('debts.index') }}"
                    class="group flex items-center gap-3 rounded-2xl border border-purple-100 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-pink-100 text-3xl">
                            💳
                        </div>

                        <div class="flex-1">
                            <h4 class="font-extrabold text-purple-900">
                                Debt / PayLater Tracker
                            </h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Pantau utang dan jadwal cicilanmu.
                            </p>
                        </div>

                        <span class="text-xl text-purple-400 transition group-hover:translate-x-1">
                            →
                        </span>
                    </a>
                    
                    <!-- Payment Reminder -->
                    <a href="{{ route('reminders.index') }}"
                    class="group flex items-center gap-3 rounded-2xl border border-purple-100 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-3xl">
                            🔔
                        </div>

                        <div class="flex-1">
                            <h4 class="font-extrabold text-purple-900">
                                Payment Reminder
                            </h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Pantau tanggal jatuh tempo pembayaran.
                            </p>
                        </div>

                        <span class="text-xl text-purple-400 transition group-hover:translate-x-1">
                            →
                        </span>
                    </a>

                    <!-- interest calculator -->
                    <a href="{{ route('calculator.index') }}"
                    class="group flex items-center gap-3 rounded-2xl border border-purple-100 bg-white p-4 shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-orange-100 text-3xl">
                            🧮
                        </div>

                        <div class="flex-1">
                            <h4 class="font-extrabold text-purple-900">
                                Interest Calculator
                            </h4>
                            <p class="mt-1 text-sm text-gray-500">
                                Simulasikan bunga dan estimasi cicilan PayLater.
                            </p>
                        </div>

                        <span class="text-xl text-purple-400 transition group-hover:translate-x-1">
                            →
                        </span>
                    </a>                

                </div>
            </div>

            <!-- Ringkasan Keuangan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

                <div class="fq-card fq-purple">
                    <p class="fq-label">Saldo Bersih</p>
                    <p class="fq-value">
                        Rp{{ number_format($income - $expense, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-purple-600 mt-2">Pemasukan - Pengeluaran</p>
                </div>

                <div class="fq-card fq-green">
                    <p class="fq-label">Total Pemasukan</p>
                    <p class="fq-value text-green-700">
                        Rp{{ number_format($income, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-green-600 mt-2">Seluruh pemasukan tercatat</p>
                </div>

                <div class="fq-card fq-pink">
                    <p class="fq-label">Total Pengeluaran</p>
                    <p class="fq-value text-pink-700">
                        Rp{{ number_format($expense, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-pink-600 mt-2">Seluruh pengeluaran tercatat</p>
                </div>

                <div class="fq-card fq-orange">
                    <p class="fq-label">Sisa Utang PayLater</p>
                    <p class="fq-value text-orange-700">
                        Rp{{ number_format($totalDebt, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-orange-600 mt-2">
                        {{ $activeDebts->count() }} utang aktif
                    </p>
                </div>

            </div>

            
            <!-- Gamification -->
            @php
                $xpProgress = $gamification->total_xp % 100;
                $progressPercentage = $xpProgress;
            @endphp

            <a href="{{ route('achievements.index') }}"
            class="block fq-card mb-6 transition hover:-translate-y-1 hover:shadow-md hover:border-purple-200">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                    {{-- Level Information --}}
                    <div class="flex-1">

                        <p class="fq-label">FINQUEST LEVEL</p>

                        <h3 class="text-2xl font-extrabold text-purple-800 mt-1">
                            Level {{ $gamification->level }} 🌟
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Kamu sudah mengumpulkan
                            {{ number_format($gamification->total_xp) }} XP!
                        </p>

                        {{-- XP Progress --}}
                        <div class="mt-5 max-w-xl">

                            <div class="flex justify-between items-center mb-2">
                                <p class="text-xs font-semibold text-purple-700">
                                    Progress Level Berikutnya
                                </p>

                                <p class="text-xs font-bold text-purple-700">
                                    {{ $xpProgress }} / 100 XP
                                </p>
                            </div>

                            <div class="w-full h-3 rounded-full bg-purple-100 overflow-hidden">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-purple-400 to-purple-600 transition-all duration-500"
                                    style="width: {{ $progressPercentage }}%">
                                </div>
                            </div>

                            <p class="text-xs text-gray-400 mt-2">
                                {{ 100 - $xpProgress }} XP lagi menuju Level {{ $gamification->level + 1 }}!
                            </p>

                        </div>
                    </div>

                    {{-- Achievement Link --}}
                    <div class="rounded-2xl bg-purple-50 px-7 py-5 text-center transition group-hover:bg-purple-100">

                        <p class="text-4xl mb-2">🏆</p>

                        <p class="text-sm font-bold text-purple-700">
                            Keep it up!
                        </p>

                        <p class="text-xs text-purple-500 mt-1">
                            My Achievements →
                        </p>

                    </div>

                </div>

            </a>


            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Pengingat Cicilan -->
                <div class="fq-card">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="fq-section-title">📅 Pengingat Pembayaran</h3>
                        <a href="{{ route('reminders.index') }}" class="fq-link">
                            Lihat Semua →
                        </a>
                    </div>

                    @forelse ($upcomingInstallments as $installment)
                        <div class="flex justify-between items-center gap-3 py-3 border-b border-gray-100 last:border-0">
                            <div>
                                <p class="font-bold text-sm">
                                    {{ $installment->debt->provider_name ?? 'PayLater' }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Cicilan ke-{{ $installment->installment_number }}
                                    · {{ $installment->due_date->format('d M Y') }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="font-bold text-sm">
                                    Rp{{ number_format($installment->installment_amount - $installment->paid_amount, 0, ',', '.') }}
                                </p>
                                <span class="text-xs {{ $installment->status === 'overdue' ? 'text-red-600' : 'text-orange-500' }}">
                                    {{ $installment->status === 'overdue' ? 'Terlambat' : 'Akan datang' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <p class="text-3xl mb-2">🎉</p>
                            <p class="text-sm text-gray-500">
                                Belum ada pembayaran yang perlu diingat.
                            </p>
                        </div>
                    @endforelse
                </div>

                <!-- Transaksi Terbaru -->
                <div class="fq-card">
                    <div class="flex justify-between items-center mb-5">
                        <h3 class="fq-section-title">💸 Transaksi Terbaru</h3>
                        <span class="fq-link">5 terakhir</span>
                    </div>

                    @forelse ($recentTransactions as $transaction)
                        <div class="flex justify-between items-center gap-3 py-3 border-b border-gray-100 last:border-0">
                            <div>
                                <p class="font-bold text-sm">
                                    {{ $transaction->description ?: ($transaction->category->name ?? 'Transaksi') }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $transaction->transaction_date->format('d M Y') }}
                                </p>
                            </div>

                            <p class="font-bold text-sm {{ $transaction->type === 'income' ? 'text-green-600' : 'text-pink-600' }}">
                                {{ $transaction->type === 'income' ? '+' : '-' }}Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                            </p>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <p class="text-3xl mb-2">📝</p>
                            <p class="text-sm text-gray-500">
                                Belum ada transaksi. Yuk, catat transaksi pertamamu!
                            </p>
                        </div>
                    @endforelse
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
