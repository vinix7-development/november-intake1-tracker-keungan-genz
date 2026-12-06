<x-app-layout>
    <div class="py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6">
                <a href="{{ route('dashboard') }}"
                    class="text-sm font-semibold text-purple-600 hover:text-purple-800">
                    ← Kembali ke Dashboard
                </a>

                <h1 class="mt-4 text-2xl font-bold text-purple-800">
                    Interest Calculator 🧮
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Simulasikan bunga dan cicilan PayLater sebelum mengambil keputusan.
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">

                {{-- Form Input --}}
                <div class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
                    <h2 class="mb-5 text-lg font-bold text-purple-800">
                        Masukkan Detail Pinjaman
                    </h2>

                    <div class="space-y-5">
                        <div>
                            <label for="principal"
                                class="mb-2 block text-sm font-semibold text-gray-700">
                                Nominal Pinjaman (Rp)
                            </label>

                            <input type="number" id="principal" min="1"
                                placeholder="Contoh: 1000000"
                                class="w-full rounded-xl border-gray-200 focus:border-purple-400 focus:ring-purple-300">
                        </div>

                        <div>
                            <label for="interest_rate"
                                class="mb-2 block text-sm font-semibold text-gray-700">
                                Bunga per Bulan (%)
                            </label>

                            <input type="number" id="interest_rate"
                                min="0" max="100" step="0.01"
                                placeholder="Contoh: 2"
                                class="w-full rounded-xl border-gray-200 focus:border-purple-400 focus:ring-purple-300">
                        </div>

                        <div>
                            <label for="tenor"
                                class="mb-2 block text-sm font-semibold text-gray-700">
                                Tenor (Bulan)
                            </label>

                            <input type="number" id="tenor"
                                min="1" max="60"
                                placeholder="Contoh: 3"
                                class="w-full rounded-xl border-gray-200 focus:border-purple-400 focus:ring-purple-300">
                        </div>

                        <button type="button" id="resetCalculator"
                            class="w-full rounded-xl bg-purple-100 px-4 py-3 font-semibold text-purple-700 transition hover:bg-purple-200">
                            Reset Kalkulator
                        </button>
                    </div>
                </div>

                {{-- Hasil Perhitungan --}}
                <div class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
                    <h2 class="mb-5 text-lg font-bold text-purple-800">
                        Hasil Simulasi ✨
                    </h2>

                    <div class="space-y-4">
                        <div class="rounded-xl bg-purple-50 p-4">
                            <p class="text-sm text-gray-500">Pokok Pinjaman</p>
                            <p id="resultPrincipal"
                                class="mt-1 text-xl font-bold text-purple-800">
                                Rp0
                            </p>
                        </div>

                        <div class="rounded-xl bg-pink-50 p-4">
                            <p class="text-sm text-gray-500">Total Bunga</p>
                            <p id="resultInterest"
                                class="mt-1 text-xl font-bold text-pink-600">
                                Rp0
                            </p>
                        </div>

                        <div class="rounded-xl bg-orange-50 p-4">
                            <p class="text-sm text-gray-500">Total Pembayaran</p>
                            <p id="resultTotal"
                                class="mt-1 text-xl font-bold text-orange-600">
                                Rp0
                            </p>
                        </div>

                        <div class="rounded-xl bg-green-50 p-4">
                            <p class="text-sm text-gray-500">
                                Estimasi Cicilan per Bulan
                            </p>
                            <p id="resultInstallment"
                                class="mt-1 text-2xl font-bold text-green-700">
                                Rp0
                            </p>
                        </div>
                    </div>

                    <p id="calculatorMessage"
                        class="mt-4 text-center text-xs text-gray-400">
                        Masukkan detail pinjaman untuk melihat hasil simulasi.
                    </p>
                </div>
            </div>

            {{-- Informasi --}}
            <div class="mt-6 rounded-2xl border border-purple-100 bg-purple-50 p-5">
                <h3 class="font-bold text-purple-800">
                    💡 Informasi Perhitungan
                </h3>

                <p class="mt-2 text-sm leading-relaxed text-gray-600">
                    Kalkulator menggunakan metode bunga flat, yaitu bunga
                    dihitung berdasarkan pokok pinjaman awal dan dikalikan
                    dengan jumlah tenor.
                </p>

                <p class="mt-2 text-xs leading-relaxed text-gray-500">
                    Hasil simulasi merupakan estimasi berdasarkan data yang
                    dimasukkan, bukan tagihan resmi dari penyedia PayLater.
                    Biaya administrasi, biaya layanan, dan metode perhitungan
                    lain dari penyedia belum diperhitungkan.
                </p>
            </div>

        </div>
    </div>

    {{-- JavaScript --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const principalInput = document.getElementById('principal');
            const interestInput = document.getElementById('interest_rate');
            const tenorInput = document.getElementById('tenor');
            const resetButton = document.getElementById('resetCalculator');

            const formatRupiah = (value) => {
                return 'Rp' + Math.round(value).toLocaleString('id-ID');
            };

            function calculateInterest() {
                const principal = Number(principalInput.value);
                const interestRate = Number(interestInput.value);
                const tenor = Number(tenorInput.value);

                const message = document.getElementById('calculatorMessage');

                const resultPrincipal = document.getElementById('resultPrincipal');
                const resultInterest = document.getElementById('resultInterest');
                const resultTotal = document.getElementById('resultTotal');
                const resultInstallment = document.getElementById('resultInstallment');

                const valid =
                    principalInput.value !== '' &&
                    interestInput.value !== '' &&
                    tenorInput.value !== '' &&
                    Number.isFinite(principal) &&
                    Number.isFinite(interestRate) &&
                    Number.isFinite(tenor) &&
                    principal >= 1 &&
                    interestRate >= 0 &&
                    interestRate <= 100 &&
                    tenor >= 1 &&
                    tenor <= 60 &&
                    Number.isInteger(tenor);

                if (!valid) {
                    resultPrincipal.textContent = 'Rp0';
                    resultInterest.textContent = 'Rp0';
                    resultTotal.textContent = 'Rp0';
                    resultInstallment.textContent = 'Rp0';

                    message.textContent =
                        'Masukkan nominal, bunga (0–100%), dan tenor (1–60 bulan) yang valid.';

                    return;
                }

                const totalInterest =
                    principal * (interestRate / 100) * tenor;

                const totalPayment = principal + totalInterest;
                const monthlyInstallment = totalPayment / tenor;

                resultPrincipal.textContent = formatRupiah(principal);
                resultInterest.textContent = formatRupiah(totalInterest);
                resultTotal.textContent = formatRupiah(totalPayment);
                resultInstallment.textContent = formatRupiah(monthlyInstallment);

                message.textContent =
                    'Perhitungan berhasil diperbarui berdasarkan input kamu ✨';
            }

            [principalInput, interestInput, tenorInput].forEach(input => {
                input.addEventListener('input', calculateInterest);
            });

            resetButton.addEventListener('click', function () {
                principalInput.value = '';
                interestInput.value = '';
                tenorInput.value = '';

                calculateInterest();
            });
        });
    </script>
</x-app-layout>
