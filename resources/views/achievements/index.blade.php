<x-app-layout>
    <div class="min-h-screen bg-[#faf8ff] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('dashboard') }}"
                class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-purple-600 hover:text-purple-800">
                    ← Kembali ke Dashboard
                </a>

                <h1 class="text-3xl font-bold text-gray-800">
                    My Achievements 🏆
                </h1>
                <p class="mt-2 text-gray-500">
                    Setiap langkah kecil adalah pencapaian besar. Terus kumpulkan XP-mu!
                </p>
            </div>

            {{-- Summary --}}
            <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Achievement Unlocked</p>
                    <div class="mt-2 flex items-center gap-3">
                        <span class="text-3xl">🏅</span>
                        <p class="text-3xl font-bold text-purple-600">
                            {{ $unlockedCount }} / {{ $achievements->count() }}
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl border border-pink-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total Bonus XP</p>
                    <div class="mt-2 flex items-center gap-3">
                        <span class="text-3xl">✨</span>
                        <p class="text-3xl font-bold text-pink-500">
                            +{{ $totalBonusXp }} XP
                        </p>
                    </div>
                </div>
            </div>

            {{-- Achievement List --}}
            <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-800">Your Collection</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Selesaikan tantangan untuk membuka semua achievement!
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @forelse ($achievements as $achievement)
                    @php
                        $isUnlocked = $achievement->userAchievements->isNotEmpty();

                        $icons = [
                            'First Step' => '🌱',
                            'Consistent Recorder' => '📝',
                            'First Payment' => '💳',
                            'Responsible Payer' => '⭐',
                        ];

                        $icon = $icons[$achievement->name] ?? '🏆';
                    @endphp

                    <div class="rounded-2xl border p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md
                        {{ $isUnlocked
                            ? 'border-purple-200 bg-gradient-to-br from-white to-purple-50'
                            : 'border-gray-200 bg-white' }}">

                        <div class="flex items-start gap-4">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl text-3xl
                                {{ $isUnlocked ? 'bg-purple-100' : 'bg-gray-100 grayscale' }}">
                                {{ $icon }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                                    <h3 class="font-bold text-gray-800">
                                        {{ $achievement->name }}
                                    </h3>

                                    @if ($isUnlocked)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            ✓ Unlocked
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-500">
                                            🔒 Locked
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm leading-relaxed text-gray-500">
                                    {{ $achievement->description }}
                                </p>

                                <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                                    <span class="text-xs font-medium text-gray-400">
                                        XP Reward
                                    </span>
                                    <span class="font-bold text-purple-600">
                                        +{{ $achievement->xp_reward }} XP
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white p-10 text-center">
                        <div class="mb-3 text-4xl">🏆</div>
                        <h3 class="font-bold text-gray-700">Belum ada achievement</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Achievement akan muncul setelah berhasil ditambahkan ke sistem.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
