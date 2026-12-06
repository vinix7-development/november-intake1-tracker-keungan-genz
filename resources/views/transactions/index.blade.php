<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-bold text-purple-900">Financial Tracker 💸</h2>
            <p class="text-sm text-gray-500 mt-1">Catat dan pantau setiap pemasukan serta pengeluaranmu.</p>
        </div>
    </x-slot>

    

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-5 rounded-xl bg-green-100 p-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif
            
            <a href="{{ route('dashboard') }}"
                class="mb-5 inline-block text-sm font-bold text-purple-600 hover:text-purple-800">
                ← Kembali ke Dashboard
            </a>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-xl font-bold text-purple-900">Riwayat Transaksi</h3>
                    <p class="text-sm text-gray-500">Semua transaksi keuanganmu ada di sini.</p>
                </div>

                <a href="{{ route('transactions.create') }}"
                   class="inline-flex justify-center rounded-xl bg-purple-600 px-5 py-3 text-sm font-bold text-white hover:bg-purple-700">
                    + Tambah Transaksi
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="rounded-2xl bg-purple-100 p-5">
                    <p class="text-sm font-semibold text-purple-600">Saldo Bersih</p>
                    <p class="mt-2 text-2xl font-extrabold text-purple-900">
                        Rp{{ number_format($income - $expense, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-2xl bg-green-100 p-5">
                    <p class="text-sm font-semibold text-green-700">Pemasukan</p>
                    <p class="mt-2 text-2xl font-extrabold text-green-800">
                        Rp{{ number_format($income, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-2xl bg-pink-100 p-5">
                    <p class="text-sm font-semibold text-pink-700">Pengeluaran</p>
                    <p class="mt-2 text-2xl font-extrabold text-pink-800">
                        Rp{{ number_format($expense, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-purple-100 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-purple-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-purple-800">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-purple-800">Keterangan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-purple-800">Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase text-purple-800">Jenis</th>
                                <th class="px-6 py-4 text-right text-xs font-bold uppercase text-purple-800">Nominal</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase text-purple-800">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $transaction)
                                <tr class="hover:bg-purple-50/40">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $transaction->transaction_date->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                                        {{ $transaction->description ?: '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $transaction->category->name ?? 'Tanpa kategori' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($transaction->type === 'income')
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">Pemasukan</span>
                                        @else
                                            <span class="rounded-full bg-pink-100 px-3 py-1 text-xs font-bold text-pink-700">Pengeluaran</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-bold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-pink-600' }}">
                                        {{ $transaction->type === 'income' ? '+' : '-' }}Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                                    </td>
                                    
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('transactions.edit', $transaction) }}"
                                            class="inline-flex items-center justify-center rounded-lg bg-purple-100 px-3 py-2 text-xs font-bold text-purple-700 hover:bg-purple-200 transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('transactions.destroy', $transaction) }}"
                                                method="POST"
                                                class="inline-flex"
                                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="inline-flex items-center justify-center rounded-lg bg-red-100 px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-200 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-14 text-center">
                                        <p class="text-4xl mb-3">📝</p>
                                        <p class="font-bold text-gray-700">Belum ada transaksi</p>
                                        <p class="mt-1 text-sm text-gray-500">Yuk, catat transaksi pertamamu!</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $transactions->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
