<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>FinQuest - Personal Finance Tracker</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Level Up Notification -->
        @if (session('level_up'))
            <div id="level-up-notification"
                class="fixed top-5 left-1/2 -translate-x-1/2 z-[10000] w-[360px] max-w-[calc(100%-2rem)]">

                <div class="bg-white border-2 border-purple-300 shadow-2xl rounded-2xl p-5 text-center">

                    <div class="text-5xl mb-2">🎉</div>

                    <p class="text-purple-600 text-xs font-bold uppercase tracking-widest">
                        Level Up!
                    </p>

                    <h2 class="text-3xl font-extrabold text-purple-700 mt-1">
                        LEVEL {{ session('level_up.level') }}
                    </h2>

                    <p class="text-gray-600 text-sm mt-2">
                        Selamat! Kamu berhasil mencapai level baru!
                    </p>

                    <p class="text-purple-500 text-sm font-semibold mt-2">
                        Keep building healthy financial habits!
                    </p>

                </div>
            </div>
        @endif

        <!-- Achievement Notification -->
        @if (session('unlocked_achievements'))
            <div id="achievement-notifications"
                class="fixed top-5 right-5 z-[9999] flex flex-col gap-3 w-[340px] max-w-[calc(100%-2rem)]">

                @foreach (session('unlocked_achievements') as $achievement)
                    <div class="achievement-toast bg-white border border-purple-200 shadow-xl rounded-2xl p-4 flex gap-3 items-start">

                        <div class="w-14 h-14 shrink-0 rounded-xl bg-purple-100 flex items-center justify-center text-3xl">
                            🏆
                        </div>

                        <div class="flex-1">
                            <p class="text-purple-600 text-xs font-bold uppercase tracking-wide">
                                Achievement Unlocked!
                            </p>

                            <h3 class="font-bold text-gray-800 mt-1">
                                {{ $achievement['name'] }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $achievement['description'] }}
                            </p>

                            <p class="text-sm font-bold text-purple-600 mt-2">
                                +{{ $achievement['xp_reward'] }} XP Bonus
                            </p>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

        {{-- Success Notification --}}
        @if (session('success'))
            <div id="success-notification"
                class="fixed bottom-5 right-5 z-[9998] bg-green-100 border border-green-200 text-green-800 px-5 py-3 rounded-xl shadow-lg">
                <p class="font-semibold">
                    ✓ {{ session('success') }}
                </p>
            </div>
        @endif

        <style>
            .achievement-toast,
            #success-notification {
                animation: toastEnter 0.4s ease forwards;
            }

            .toast-hide {
                animation: toastExit 0.4s ease forwards;
            }

            @keyframes toastEnter {
                from {
                    opacity: 0;
                    transform: translateX(30px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            @keyframes toastExit {
                from {
                    opacity: 1;
                    transform: translateX(0);
                }
                to {
                    opacity: 0;
                    transform: translateX(30px);
                }
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const notifications = document.querySelectorAll(
                    '.achievement-toast, #success-notification, #level-up-notification'
                );

                notifications.forEach((notification, index) => {
                    setTimeout(() => {
                        notification.classList.add('toast-hide');

                        setTimeout(() => {
                            notification.remove();
                        }, 400);
                    }, 4000 + (index * 500));
                });
            });
        </script>
    </body>
</html>
