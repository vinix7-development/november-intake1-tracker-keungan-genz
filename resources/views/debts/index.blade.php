<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-purple-900">Debt / PayLater Tracker 💳</h2>
            <p class="mt-1 text-sm text-gray-500">Pantau kewajiban dan jadwal pembayaranmu.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-5 rounded-xl bg-green-100 p-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-xl bg-red-100 p-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            <a href="{{ route('dashboard') }}"
                class="mb-5 inline-block text-sm font-bold text-purple-600 hover:text-purple-800">
                ← Kembali ke Dashboard
            </a>

            <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-xl font-bold text-purple-900">Daftar Utang</h3>
                    <p class="text-sm text-gray-500">Kelola seluruh pinjaman PayLater-mu.</p>
                </div>

                <a href="{{ route('debts.create') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-purple-600 px-5 py-3 text-sm font-bold text-white hover:bg-purple-700">
                    + Tambah Utang
                </a>
            </div>

            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-purple-100 p-5">
                    <p class="text-sm font-semibold text-purple-700">Total Sisa Kewajiban</p>
                    <p class="mt-2 text-2xl font-extrabold text-purple-900">
                        Rp{{ number_format($totalRemaining, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-2xl bg-orange-100 p-5">
                    <p class="text-sm font-semibold text-orange-700">Utang Belum Lunas</p>
                    <p class="mt-2 text-2xl font-extrabold text-orange-900">
                        {{ $activeCount }} utang
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                @forelse ($debts as $debt)
                    @php
                        $paid = $debt->installments->sum('paid_amount');
                        $remaining = max(0, $debt->total_amount - $paid);
                        $progress = $debt->total_amount > 0
                            ? min(100, ($paid / $debt->total_amount) * 100)
                            : 0;
                    @endphp

                    <div class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="text-lg font-extrabold text-purple-900">
                                        {{ $debt->provider_name }}
                                    </h4>

                                    @if ($debt->status === 'paid')
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">Lunas</span>
                                    @elseif ($debt->status === 'overdue')
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">Terlambat</span>
                                    @else
                                        <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-bold text-orange-700">Aktif</span>
                                    @endif
                                </div>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $debt->debt_name ?: 'Pinjaman PayLater' }}
                                </p>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-xs text-gray-500">Sisa kewajiban</p>
                                <p class="text-xl font-extrabold text-purple-800">
                                    Rp{{ number_format($remaining, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-4">
                            <div>
                                <p class="text-xs text-gray-500">Pokok Pinjaman</p>
                                <p class="mt-1 text-sm font-bold">Rp{{ number_format($debt->principal, 0, ',', '.') }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Total Bunga</p>
                                <p class="mt-1 text-sm font-bold">Rp{{ number_format($debt->total_interest, 0, ',', '.') }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Tenor</p>
                                <p class="mt-1 text-sm font-bold">{{ $debt->tenor_months }} bulan</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Total Kewajiban</p>
                                <p class="mt-1 text-sm font-bold">Rp{{ number_format($debt->total_amount, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="mb-2 flex justify-between text-xs">
                                <span class="font-semibold text-gray-600">Progress pembayaran</span>
                                <span class="font-bold text-purple-700">{{ number_format($progress, 0) }}%</span>
                            </div>

                            <div class="h-2 overflow-hidden rounded-full bg-purple-100">
                                <div class="h-full rounded-full bg-purple-500"
                                     style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <a href="{{ route('debts.show', $debt) }}"
                               class="rounded-lg bg-purple-100 px-4 py-2 text-sm font-bold text-purple-700 hover:bg-purple-200">
                                Lihat Detail
                            </a>

                            <a href="{{ route('debts.edit', $debt) }}" 
                               class="rounded-lg bg-orange-100 px-4 py-2 text-xs font-bold text-orange-700 hover:bg-orange-200">
                                Edit
                            </a>

                            <form action="{{ route('debts.destroy', $debt) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus utang beserta seluruh jadwal cicilannya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="rounded-lg bg-red-100 px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-200">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-purple-100 bg-white py-14 text-center">
                        <p class="mb-3 text-4xl">💳</p>
                        <p class="font-bold text-gray-700">Belum ada data utang</p>
                        <p class="mt-1 text-sm text-gray-500">Data PayLater yang kamu tambahkan akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $debts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
