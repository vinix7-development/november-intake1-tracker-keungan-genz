<nav x-data="{ open: false, profileOpen: false }"
     class="sticky top-0 z-50 border-b border-purple-100 bg-white/95 shadow-sm backdrop-blur">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-16 items-center justify-between gap-4">

            {{-- FinQuest Brand --}}
            <a href="{{ route('dashboard') }}"
               class="flex shrink-0 items-center gap-2.5">

                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-100 text-2xl">
                    🪙
                </span>

                <span class="text-xl font-extrabold tracking-tight text-purple-800">
                    FinQuest<span class="text-purple-400">.</span>
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden items-center gap-1 lg:flex">

                @php
                    $navItems = [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => '🏠'],
                        ['route' => 'transactions.index', 'label' => 'Financial Tracker', 'icon' => '💸'],
                        ['route' => 'debts.index', 'label' => 'Debt Tracker', 'icon' => '💳'],
                        ['route' => 'reminders.index', 'label' => 'Reminder', 'icon' => '🔔'],
                        ['route' => 'calculator.index', 'label' => 'Calculator', 'icon' => '🧮'],
                        ['route' => 'achievements.index', 'label' => 'Achievements', 'icon' => '🏆'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="rounded-xl px-3 py-2 text-sm font-semibold transition
                       {{ request()->routeIs($item['route'])
                            ? 'bg-purple-100 text-purple-800'
                            : 'text-gray-500 hover:bg-purple-50 hover:text-purple-700' }}">

                        <span class="mr-1">{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach

            </div>

            {{-- Desktop Profile Dropdown --}}
            <div class="relative hidden shrink-0 lg:block"
                 @click.outside="profileOpen = false">

                <button @click="profileOpen = !profileOpen"
                        class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-purple-800 transition hover:bg-purple-50">

                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-100">
                        👤
                    </span>

                    <span class="max-w-28 truncate">{{ Auth::user()->name }}</span>

                    <svg class="h-4 w-4 transition"
                         :class="{ 'rotate-180': profileOpen }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="m6 9 6 6 6-6"/>
                    </svg>
                </button>

                <div x-show="profileOpen"
                     x-transition
                     x-cloak
                     class="absolute right-0 mt-2 w-52 rounded-2xl border border-purple-100 bg-white p-2 shadow-xl">

                    <a href="{{ route('profile.edit') }}"
                       class="block rounded-xl px-4 py-3 text-sm font-medium text-gray-600 hover:bg-purple-50 hover:text-purple-700">
                        ⚙️ My Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="w-full rounded-xl px-4 py-3 text-left text-sm font-medium text-red-500 hover:bg-red-50">
                            ↪ Logout
                        </button>
                    </form>
                </div>
            </div>

            {{-- Mobile Menu Button --}}
            <button @click="open = !open"
                    class="flex h-10 w-10 items-center justify-center rounded-xl text-purple-700 hover:bg-purple-50 lg:hidden">

                <svg x-show="!open" class="h-6 w-6" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-show="open" x-cloak class="h-6 w-6" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>

        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div x-show="open"
         x-transition
         x-cloak
         class="border-t border-purple-100 bg-white px-4 pb-4 pt-3 lg:hidden">

        <div class="space-y-1">

            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition
                   {{ request()->routeIs($item['route'])
                        ? 'bg-purple-100 text-purple-800'
                        : 'text-gray-600 hover:bg-purple-50 hover:text-purple-700' }}">

                    <span class="text-lg">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach

        </div>

        <div class="mt-3 border-t border-purple-100 pt-3">

            <div class="px-4 py-2">
                <p class="font-bold text-purple-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
            </div>

            <a href="{{ route('profile.edit') }}"
               class="block rounded-xl px-4 py-3 text-sm font-medium text-gray-600 hover:bg-purple-50">
                ⚙️ My Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full rounded-xl px-4 py-3 text-left text-sm font-medium text-red-500 hover:bg-red-50">
                    ↪ Logout
                </button>
            </form>

        </div>
    </div>

</nav>
