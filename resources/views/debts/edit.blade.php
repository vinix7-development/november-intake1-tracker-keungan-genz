<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-purple-900">Edit Utang PayLater</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm sm:p-8">

                <h3 class="text-lg font-extrabold text-purple-900">Informasi Pinjaman 💳</h3>
                <p class="mb-6 mt-1 text-sm text-gray-500">
                    Masukkan detail pinjaman untuk membuat jadwal cicilan otomatis.
                </p>

                @if ($hasPaidInstallments)
                    <div class="mb-4 rounded-lg bg-yellow-50 p-4 text-yellow-800">
                        <strong>Informasi:</strong>
                        Utang ini sudah memiliki cicilan yang dibayar.
                        Untuk menjaga riwayat pembayaran, hanya nama penyedia
                        dan nama utang yang bisa diubah.
                    </div>
                @endif

                <form action="{{ route('debts.update', $debt) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2 block text-sm font-bold text-gray-700">Penyedia PayLater</label>
                        <input type="text" name="provider_name"
                               value="{{ old('provider_name', $debt->provider_name) }}"
                               placeholder="Contoh: SPayLater, GoPayLater, Kredivo"
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                               required>
                        @error('provider_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-gray-700">Nama Pinjaman (Opsional)</label>
                        <input type="text" name="debt_name"
                               value="{{ old('debt_name', $debt->debt_name) }}"
                               placeholder="Contoh: Pembelian laptop"
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500">
                        @error('debt_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-gray-700">Pokok Pinjaman (Rp)</label>
                        <input type="number" name="principal" min="1" step="1"
                               value="{{ old('principal', $debt->principal) }}"
                               placeholder="Contoh: 1000000"
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                               required
                               @if ($hasPaidInstallments) readonly @endif>
                        @error('principal') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-gray-700">Bunga Flat per Bulan (%)</label>
                        <input type="number" name="interest_rate" min="0" max="100" step="0.01"
                               value="{{ old('interest_rate', $debt->interest_rate) }}"
                               placeholder="Contoh: 2"
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                               required
                               @if ($hasPaidInstallments) readonly @endif>
                        @error('interest_rate') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-gray-700">Tenor (Bulan)</label>
                        <input type="number" name="tenor_months" min="1" max="60"
                               value="{{ old('tenor_months', $debt->tenor_months) }}"
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                               required
                               @if ($hasPaidInstallments) readonly @endif>
                        @error('tenor_months') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-gray-700">Tanggal Mulai Pinjaman</label>
                        <input type="date" name="start_date"
                               value="{{ old('start_date', 	$debt->start_date->format('Y-m-d')) }}"
                               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                               required
                               @if ($hasPaidInstallments) readonly @endif>
                        @error('start_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="rounded-xl bg-purple-50 p-4 text-sm text-purple-800">
                        <p class="font-bold">Informasi perhitungan</p>
                        <p class="mt-1">
                            Bunga menggunakan metode flat: pokok pinjaman × bunga bulanan × tenor.
                            Hasilnya merupakan estimasi untuk pencatatan, bukan tagihan resmi penyedia PayLater.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row">
                        <a href="{{ route('debts.show', $debt) }}"
                           class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-bold text-gray-600 hover:bg-gray-50">
                            Batal
                        </a>

                        <button type="submit"
                                class="rounded-xl bg-purple-600 px-5 py-3 text-sm font-bold text-white hover:bg-purple-700">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
