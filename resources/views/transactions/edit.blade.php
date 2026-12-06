<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-purple-900">Edit Transaksi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm sm:p-8">
                <h3 class="mb-1 text-lg font-bold text-purple-900">Perbarui Transaksi ✏️</h3>
                <p class="mb-6 text-sm text-gray-500">Ubah informasi transaksi yang ingin diperbarui.</p>

                @php
                    $isEdit = true;
                @endphp

                <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('transactions._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
