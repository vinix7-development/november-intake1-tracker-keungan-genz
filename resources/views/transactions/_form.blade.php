<div class="space-y-5">
    <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Jenis Transaksi</label>
        <select name="type" id="type"
                class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500"
                required>
            <option value="expense" {{ old('type', $transaction?->type ?? 'expense') === 'expense' ? 'selected' : '' }}>
                Pengeluaran
            </option>
            <option value="income" {{ old('type', $transaction?->type ?? '') === 'income' ? 'selected' : '' }}>
                Pemasukan
            </option>
        </select>
        @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Kategori</label>
        <select name="category_id" id="category_id"
                class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500">
            <option value="">Tanpa kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                        data-type="{{ $category->type }}"
                        {{ (string) old('category_id', $transaction?->category_id) === (string) $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Nominal (Rp)</label>
        <input type="number" name="amount" min="1" step="1"
               value="{{ old('amount', $transaction?->amount) }}"
               placeholder="Contoh: 50000"
               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500"
               required>
        @error('amount') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Tanggal Transaksi</label>
        <input type="date" name="transaction_date"
               value="{{ old('transaction_date', $transaction?->transaction_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
               class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500"
               required>
        @error('transaction_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-bold text-gray-700">Keterangan (Opsional)</label>
        <textarea name="description" rows="3"
                  placeholder="Contoh: Makan siang bersama teman"
                  class="w-full rounded-xl border-gray-300 focus:border-purple-500 focus:ring-purple-500">{{ old('description', $transaction?->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col-reverse sm:flex-row gap-3 pt-2">
        <a href="{{ route('transactions.index') }}"
           class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-bold text-gray-600 hover:bg-gray-50">
            Batal
        </a>
        <button type="submit"
                class="rounded-xl bg-purple-600 px-5 py-3 text-sm font-bold text-white hover:bg-purple-700">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Transaksi' }}
        </button>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('type');
        const categorySelect = document.getElementById('category_id');

        function filterCategories() {
            const selectedType = typeSelect.value;
            const selectedOption = categorySelect.value;

            Array.from(categorySelect.options).forEach(option => {
                if (!option.dataset.type) return;

                option.hidden = option.dataset.type !== selectedType;
                option.disabled = option.dataset.type !== selectedType;
            });

            const current = categorySelect.selectedOptions[0];
            if (current && current.dataset.type && current.dataset.type !== selectedType) {
                categorySelect.value = '';
            }
        }

        typeSelect.addEventListener('change', filterCategories);
        filterCategories();
    });
</script>
</div>
