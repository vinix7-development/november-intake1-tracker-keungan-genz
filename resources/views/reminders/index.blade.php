<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-purple-900">Payment Reminder 🔔</h2>
            <p class="mt-1 text-sm text-gray-500">
                Jangan sampai melewatkan jadwal pembayaranmu.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <a href="{{ route('dashboard') }}"
               class="mb-5 inline-block text-sm font-bold text-purple-600 hover:text-purple-800">
                ← Kembali ke Dashboard
            </a>

            <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-2xl bg-purple-100 p-5">
                    <p class="text-sm font-semibold text-purple-700">Total Tagihan Belum Dibayar</p>
                    <p class="mt-2 text-2xl font-extrabold text-purple-900">
                        Rp{{ number_format($totalUnpaid, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-2xl bg-red-100 p-5">
                    <p class="text-sm font-semibold text-red-700">Terlambat</p>
                    <p class="mt-2 text-2xl font-extrabold text-red-800">
                        {{ $overdueCount }} cicilan
                    </p>
                </div>

                <div class="rounded-2xl bg-orange-100 p-5">
                    <p class="text-sm font-semibold text-orange-700">Jatuh Tempo Hari Ini</p>
                    <p class="mt-2 text-2xl font-extrabold text-orange-800">
                        {{ $todayCount }} cicilan
                    </p>
                </div>

                <div class="rounded-2xl bg-green-100 p-5">
                    <p class="text-sm font-semibold text-green-700">Akan Datang</p>
                    <p class="mt-2 text-2xl font-extrabold text-green-800">
                        {{ $upcomingCount }} cicilan
                    </p>
                </div>

            </div>

            <div class="mb-5">
                <h3 class="text-xl font-extrabold text-purple-900">Jadwal Pembayaran</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar seluruh cicilan yang belum diselesaikan.
                </p>
            </div>

            <div class="space-y-4">
                @forelse ($installments as $installment)
                    @php
                        $dueDate = $installment->due_date;
                        $isOverdue = $dueDate->lt(today());
                        $isToday = $dueDate->isToday();
                    @endphp

                    <div class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-extrabold text-purple-900">
                                        {{ $installment->debt->provider_name }}
                                    </h4>

                                    @if ($isOverdue)
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                            Terlambat
                                        </span>
                                    @elseif ($isToday)
                                        <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-bold text-orange-700">
                                            Jatuh Tempo Hari Ini
                                        </span>
                                    @else
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                                            Akan Datang
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1 text-sm text-gray-600">
                                    {{ $installment->debt->debt_name ?: 'Pinjaman PayLater' }}
                                </p>

                                <p class="mt-2 text-xs text-gray-500">
                                    Cicilan ke-{{ $installment->installment_number }}
                                    · Jatuh tempo {{ $dueDate->format('d M Y') }}
                                </p>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-xs text-gray-500">Nominal pembayaran</p>
                                <p class="mt-1 text-xl font-extrabold text-purple-800">
                                    Rp{{ number_format(max(0, $installment->installment_amount - $installment->paid_amount), 0, ',', '.') }}
                                </p>

                                <a href="{{ route('debts.show', $installment->debt) }}"
                                   class="mt-2 inline-block text-sm font-bold text-purple-600 hover:text-purple-800">
                                    Lihat Detail Cicilan →
                                </a>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-purple-100 bg-white py-14 text-center">
                        <p class="mb-3 text-4xl">🎉</p>
                        <p class="font-bold text-gray-700">Tidak ada pembayaran tertunda!</p>
                        <p class="mt-1 text-sm text-gray-500">
                            Semua jadwal pembayaranmu sudah diselesaikan.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
