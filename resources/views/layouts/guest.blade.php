<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FinQuest - Personal Finance Tracker</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">

    <main class="fq-auth-page">

        <div class="fq-decoration fq-decoration-one"></div>
        <div class="fq-decoration fq-decoration-two"></div>
        <div class="fq-decoration fq-decoration-three"></div>

        <div class="fq-auth-container">

            <a href="/" class="fq-brand">
                <span class="fq-brand-icon">🪙</span>
                <span class="fq-brand-name">FinQuest<span>.</span></span>
            </a>

            <p class="fq-tagline">
                Your Financial Journey Starts Here
            </p>

            <section class="fq-auth-card">
                {{ $slot }}
            </section>

            <p class="fq-footer">
                Small Steps, Big Dreams ✨
            </p>

        </div>

    </main>

</body>
</html>
