<x-guest-layout>
    <div class="text-center">

        <div class="mb-5 text-5xl">💌</div>

        <h2 class="text-2xl font-extrabold text-purple-900">
            Verify Your Email
        </h2>

        <p class="mt-3 text-sm leading-relaxed text-gray-600">
            Terima kasih sudah bergabung dengan FinQuest!
            Sebelum mulai mengelola keuanganmu, silakan verifikasi
            alamat email melalui link yang sudah kami kirimkan.
        </p>

        <p class="mt-2 text-sm text-gray-500">
            Belum menerima email? Kamu bisa meminta kami mengirimkannya kembali.
        </p>

    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 rounded-xl bg-green-50 p-4 text-sm font-medium text-green-700">
            ✓ Link verifikasi baru berhasil dikirim ke alamat emailmu.
        </div>
    @endif

    <div class="mt-6">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit"
                class="w-full rounded-xl bg-purple-600 px-4 py-3 font-bold text-white transition hover:bg-purple-700">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
            @csrf

            <button type="submit"
                class="text-sm font-medium text-gray-500 underline hover:text-purple-700">
                Logout
            </button>
        </form>
    </div>
</x-guest-layout>
