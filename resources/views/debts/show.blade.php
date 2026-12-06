<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-purple-900">Detail Pinjaman 💳</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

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

            <a href="{{ route('debts.index') }}"
               class="mb-5 inline-block text-sm font-bold text-purple-600 hover:text-purple-800">
                ← Kembali ke Daftar Utang
            </a>

            <div class="mb-6 rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col justify-between gap-3 sm:flex-row">
                    <div>
                        <h3 class="text-xl font-extrabold text-purple-900">
                            {{ $debt->provider_name }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $debt->debt_name ?: 'Pinjaman PayLater' }}
                        </p>
                    </div>

                    <div>
                        @if ($debt->status === 'paid')
                            <span class="rounded-full bg-green-100 px-3 py-2 text-xs font-bold text-green-700">Lunas</span>
                        @elseif ($debt->status === 'overdue')
                            <span class="rounded-full bg-red-100 px-3 py-2 text-xs font-bold text-red-700">Terlambat</span>
                        @else
                            <span class="rounded-full bg-orange-100 px-3 py-2 text-xs font-bold text-orange-700">Aktif</span>
                        @endif
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl bg-purple-50 p-4">
                        <p class="text-xs text-gray-500">Pokok Pinjaman</p>
                        <p class="mt-2 font-extrabold text-purple-900">
                            Rp{{ number_format($debt->principal, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-pink-50 p-4">
                        <p class="text-xs text-gray-500">Total Bunga</p>
                        <p class="mt-2 font-extrabold text-pink-700">
                            Rp{{ number_format($debt->total_interest, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-green-50 p-4">
                        <p class="text-xs text-gray-500">Sudah Dibayar</p>
                        <p class="mt-2 font-extrabold text-green-700">
                            Rp{{ number_format($paidAmount, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-orange-50 p-4">
                        <p class="text-xs text-gray-500">Sisa Kewajiban</p>
                        <p class="mt-2 font-extrabold text-orange-700">
                            Rp{{ number_format($remaining, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="mb-2 text-sm font-bold text-gray-700">Jadwal pembayaran</p>
                    <p class="text-sm text-gray-500">
                        Tenor {{ $debt->tenor_months }} bulan ·
                        Bunga {{ number_format((float) $debt->interest_rate, 2, ',', '.') }}% per bulan
                    </p>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('debts.edit', $debt) }}"
                        class="rounded-lg bg-orange-100 px-4 py-2 text-xs font-bold text-orange-700 hover:bg-orange-200">
                        ✏️ Edit Utang
                    </a>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-purple-100 bg-white shadow-sm">
                <div class="border-b border-purple-100 px-6 py-5">
                    <h3 class="text-lg font-extrabold text-purple-900">Jadwal Cicilan</h3>
                    <p class="mt-1 text-sm text-gray-500">Tandai cicilan setelah pembayaran benar-benar dilakukan.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-purple-50">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-purple-800">Cicilan</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase text-purple-800">Jatuh Tempo</th>
                                <th class="px-5 py-4 text-right text-xs font-bold uppercase text-purple-800">Nominal</th>
                                <th class="px-5 py-4 text-center text-xs font-bold uppercase text-purple-800">Status</th>
                                <th class="px-5 py-4 text-center text-xs font-bold uppercase text-purple-800">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @foreach ($debt->installments as $installment)
                                <tr>
                                    <td class="px-5 py-4 text-sm font-semibold">
                                        Cicilan {{ $installment->installment_number }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $installment->due_date->format('d M Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-bold">
                                        Rp{{ number_format($installment->installment_amount, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if ($installment->status === 'paid')
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">Lunas</span>
                                        @elseif ($installment->status === 'overdue')
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">Terlambat</span>
                                        @else
                                            <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-bold text-orange-700">Belum dibayar</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        @if ($installment->status !== 'paid')
                                            <form action="{{ route('debt-installments.pay', $installment) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Konfirmasi bahwa cicilan ini sudah dibayar?')">
                                                @csrf
                                                <button type="submit"
                                                        class="whitespace-nowrap rounded-lg bg-purple-100 px-3 py-2 text-xs font-bold text-purple-700 hover:bg-purple-200">
                                                    Tandai Lunas
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-green-600">
                                                {{ $installment->paid_at?->format('d M Y') ?? 'Selesai' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
