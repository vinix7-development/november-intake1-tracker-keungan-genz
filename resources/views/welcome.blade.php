<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinQuest - Personal Finance Tracker</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap');

        :root {
            --purple: #8055D9;
            --purple-dark: #6840C0;
            --pink: #F28BC0;
            --mint: #BCEFE0;
            --text: #39304E;
            --muted: #827A96;
            --background: #FCF9FF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--background);
            color: var(--text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: min(1120px, 90%);
            margin: auto;
        }

        /* NAVBAR */
        nav {
            padding: 22px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 27px;
            font-weight: 900;
            color: var(--purple);
        }

        .logo-icon {
            width: 43px;
            height: 43px;
            background: white;
            border-radius: 14px;
            display: grid;
            place-items: center;
            box-shadow: 0 5px 18px #8055D91A;
            font-size: 23px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            font-size: 14px;
            font-weight: 700;
            color: var(--muted);
        }

        .nav-links a:hover {
            color: var(--purple);
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 23px;
            border-radius: 13px;
            font-weight: 800;
            font-size: 14px;
            transition: .2s ease;
            cursor: pointer;
        }

        .btn-outline {
            border: 1px solid #E6DDF7;
            color: var(--purple);
            background: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, #9065E8, #B18AF5);
            color: white;
            box-shadow: 0 7px 18px #9065E833;
        }

        .btn:hover {
            transform: translateY(-3px);
        }

        /* HERO */
        .hero {
            position: relative;
            padding: 95px 0 100px;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: #E9DFFF;
            filter: blur(2px);
            opacity: .65;
            top: -150px;
            left: -170px;
            z-index: -1;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: #D8F8EC;
            opacity: .7;
            right: -140px;
            bottom: -120px;
            z-index: -1;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 65px;
        }

        .hero-tag {
            display: inline-block;
            padding: 9px 16px;
            background: #F0E8FF;
            color: var(--purple);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 59px);
            line-height: 1.15;
            font-weight: 900;
            letter-spacing: -1.5px;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--purple);
        }

        .hero-description {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.8;
            max-width: 490px;
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            gap: 13px;
            flex-wrap: wrap;
        }

        .hero-note {
            margin-top: 25px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        /* HERO CARD */
        .hero-visual {
            position: relative;
        }

        .quest-card {
            background: white;
            padding: 28px;
            border-radius: 25px;
            box-shadow: 0 18px 50px #8055D91A;
            border: 1px solid #F0E9FC;
            transform: rotate(2deg);
        }

        .quest-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .quest-header h3 {
            font-size: 17px;
            font-weight: 900;
        }

        .level-badge {
            background: #FFF3D9;
            color: #D99A28;
            border-radius: 20px;
            padding: 7px 13px;
            font-size: 11px;
            font-weight: 900;
        }

        .xp-label {
            display: flex;
            justify-content: space-between;
            color: var(--muted);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .xp-bar {
            height: 12px;
            background: #F0EAF9;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .xp-progress {
            width: 70%;
            height: 100%;
            background: linear-gradient(90deg, #9A72E8, #E99ACD);
            border-radius: 20px;
        }

        .quest-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            background: #FAF7FF;
            border-radius: 15px;
            margin-top: 12px;
        }

        .quest-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: white;
            border-radius: 13px;
            font-size: 21px;
        }

        .quest-item h4 {
            font-size: 13px;
            font-weight: 900;
        }

        .quest-item p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .quest-check {
            margin-left: auto;
            color: #50B995;
            font-size: 19px;
            font-weight: 900;
        }

        .floating-star {
            position: absolute;
            right: -20px;
            top: -30px;
            font-size: 42px;
        }

        /* SECTION */
        section {
            padding: 85px 0;
        }

        .section-heading {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 45px;
        }

        .section-heading span {
            color: var(--purple);
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            font-size: 35px;
            font-weight: 900;
            margin: 12px 0;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        /* FEATURES */
        .features {
            background: white;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .feature-card {
            padding: 27px 22px;
            border: 1px solid #F0EAF8;
            border-radius: 20px;
            transition: .25s ease;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px #8055D914;
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            font-size: 26px;
            margin-bottom: 20px;
        }

        .icon-purple { background: #F0E8FF; }
        .icon-pink { background: #FFF0F7; }
        .icon-mint { background: #E8FAF3; }
        .icon-yellow { background: #FFF6DF; }

        .feature-card h3 {
            font-size: 16px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* GAMIFICATION */
        .gamification {
            background: linear-gradient(135deg, #F4EEFF, #FFF3FA);
        }

        .game-content {
            text-align: center;
            max-width: 690px;
            margin: auto;
        }

        .game-content h2 {
            font-size: 36px;
            font-weight: 900;
            margin: 15px 0;
        }

        .game-content p {
            color: var(--muted);
            line-height: 1.8;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .game-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .game-pill {
            background: white;
            padding: 13px 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #8055D910;
            font-size: 13px;
            font-weight: 900;
        }

        /* CTA */
        .cta {
            text-align: center;
            padding: 90px 20px;
        }

        .cta h2 {
            font-size: 36px;
            font-weight: 900;
            margin-bottom: 15px;
        }

        .cta p {
            color: var(--muted);
            margin-bottom: 27px;
            font-size: 14px;
        }

        /* FOOTER */
        footer {
            background: white;
            border-top: 1px solid #F0EAF8;
            padding: 28px 0;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .footer-content p {
            color: var(--muted);
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .nav-links {
                display: none;
            }

            .hero-content {
                grid-template-columns: 1fr;
                gap: 50px;
            }

            .hero {
                padding: 65px 0;
            }

            .hero-visual {
                max-width: 500px;
                width: 100%;
                margin: auto;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 520px) {
            .logo {
                font-size: 22px;
            }

            .logo-icon {
                width: 37px;
                height: 37px;
            }

            .nav-buttons {
                gap: 7px;
            }

            .nav-buttons .btn {
                padding: 10px 13px;
                font-size: 12px;
            }

            .hero h1 {
                font-size: 39px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .section-heading h2,
            .game-content h2,
            .cta h2 {
                font-size: 28px;
            }

            .quest-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="container">
        <nav>
            <a href="/" class="logo">
                <span class="logo-icon">🪙</span>
                FinQuest<span style="color: var(--pink)">.</span>
            </a>

            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#features">Features</a>
                <a href="#gamification">Gamification</a>
            </div>

            <div class="nav-buttons">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                        Dashboard →
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Get Started
                    </a>
                @endauth
            </div>
        </nav>
    </div>

    <!-- HERO -->
    <main id="home" class="hero">
        <div class="container">
            <div class="hero-content">

                <div>
                    <span class="hero-tag">
                        ✨ YOUR FINANCIAL ADVENTURE STARTS HERE
                    </span>

                    <h1>
                        Make Your Money
                        <span>Journey</span>
                        an Adventure!
                    </h1>

                    <p class="hero-description">
                        Take control of your finances, track your expenses,
                        manage your PayLater obligations, and build better
                        financial habits one quest at a time.
                    </p>

                    <div class="hero-actions">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                Explore Dashboard →
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                Start Your Journey →
                            </a>
                            <a href="#features" class="btn btn-outline">
                                Explore Features
                            </a>
                        @endauth
                    </div>

                    <p class="hero-note">
                        💜 Small Steps, Big Dreams. Start your quest today!
                    </p>
                </div>

                <!-- GAMIFIED PREVIEW -->
                <div class="hero-visual">
                    <span class="floating-star">✨</span>

                    <div class="quest-card">
                        <div class="quest-header">
                            <h3>🏆 Your Daily Quest</h3>
                            <span class="level-badge">LEVEL 01</span>
                        </div>

                        <div class="xp-label">
                            <span>Experience Points</span>
                            <span>70 / 100 XP</span>
                        </div>

                        <div class="xp-bar">
                            <div class="xp-progress"></div>
                        </div>

                        <div class="quest-item">
                            <div class="quest-icon">💰</div>
                            <div>
                                <h4>Track Your Expenses</h4>
                                <p>Keep your money organized</p>
                            </div>
                            <span class="quest-check">✓</span>
                        </div>

                        <div class="quest-item">
                            <div class="quest-icon">📅</div>
                            <div>
                                <h4>Check Your Payments</h4>
                                <p>Stay ahead of due dates</p>
                            </div>
                            <span class="quest-check">✓</span>
                        </div>

                        <div class="quest-item">
                            <div class="quest-icon">🎯</div>
                            <div>
                                <h4>Build Better Habits</h4>
                                <p>One step closer to your goal</p>
                            </div>
                            <span class="quest-check">+</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- FEATURES -->
    <section id="features" class="features">
        <div class="container">

            <div class="section-heading">
                <span>What You Can Do</span>
                <h2>Your Financial Toolkit 💜</h2>
                <p>
                    Everything you need to manage your personal finances
                    and stay on top of your PayLater obligations.
                </p>
            </div>

            <div class="feature-grid">

                <div class="feature-card">
                    <div class="feature-icon icon-purple">💰</div>
                    <h3>Financial Tracker</h3>
                    <p>
                        Record your income and expenses, organize transactions,
                        and monitor your financial balance.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon icon-pink">💳</div>
                    <h3>Debt Tracker</h3>
                    <p>
                        Keep track of your PayLater obligations, installments,
                        and remaining balances in one place.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon icon-mint">🔔</div>
                    <h3>Payment Reminder</h3>
                    <p>
                        Monitor upcoming payment deadlines and stay aware
                        of overdue installments.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon icon-yellow">🧮</div>
                    <h3>Interest Calculator</h3>
                    <p>
                        Estimate your interest, total repayment, and monthly
                        installments before making financial decisions.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- GAMIFICATION -->
    <section id="gamification" class="gamification">
        <div class="container">
            <div class="game-content">

                <span class="hero-tag">🎮 MAKE FINANCE MORE FUN</span>

                <h2>Every Good Habit Deserves a Reward!</h2>

                <p>
                    Turn your financial activities into meaningful achievements.
                    Earn experience points, level up, and celebrate every
                    positive step toward better financial management.
                </p>

                <div class="game-icons">
                    <div class="game-pill">⭐ Earn XP</div>
                    <div class="game-pill">🏆 Unlock Achievements</div>
                    <div class="game-pill">🚀 Level Up</div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Start Your Quest? ✨</h2>

            <p>
                Your journey toward better financial habits starts
                with one small step.
            </p>

            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                    Go to Dashboard →
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary">
                    Join FinQuest Now →
                </a>
            @endauth
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <a href="/" class="logo">
                    <span>🪙</span>
                    FinQuest<span style="color: var(--pink)">.</span>
                </a>

                <p>
                    © {{ date('Y') }} FinQuest. Small Steps, Big Dreams ✨
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
