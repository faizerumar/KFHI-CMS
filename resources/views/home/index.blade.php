<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KFHI-CMS | Child Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #eef7f0;
            color: #254331;
        }

        /* Navigation */

        .navbar {
            width: 100%;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.75);
            box-shadow: 0 4px 20px rgba(0, 80, 40, 0.08);
            position: relative;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }

        .brand-text h2 {
            color: #236b3b;
            font-size: 20px;
        }

        .brand-text span {
            font-size: 11px;
            color: #728078;
        }

        .login-btn {
            text-decoration: none;
            background: #2e7d32;
            color: white;
            padding: 11px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 4px 4px 10px rgba(0, 70, 30, 0.15);
            transition: 0.2s ease;
        }

        .login-btn:hover {
            background: #256b2b;
            transform: translateY(-2px);
        }

        /* Hero */

        .hero1 {
            min-height: calc(100vh - 91px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 7%;
        }

        .hero1-content {
            max-width: 900px;
            text-align: center;
        }

        .hero1-logo {
            width: 300px;
            height: 300px;
            object-fit: contain;
            margin-bottom: 1px;
        }

        .hero1 h1 {
            font-size: 48px;
            color: #216b38;
            margin-bottom: 10px;
            line-height: 1.15;
        }

        .hero1 h1 span {
            color: #3f8f4d;
        }

        .hero1 p {
            max-width: 700px;
            margin: 0 auto 30px;
            color: #65766b;
            font-size: 17px;
            line-height: 1.7;
        }

        .hero1-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .primary-btn,
        .secondary-btn {
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: 0.2s ease;
        }

        .primary-btn {
            background: #2e7d32;
            color: white;
            box-shadow: 5px 5px 12px rgba(0, 70, 30, 0.15);
        }

        .primary-btn:hover {
            background: #256b2b;
            transform: translateY(-2px);
        }

        .secondary-btn {
            background: #f4faf5;
            color: #2e7d32;
            box-shadow:
                5px 5px 12px rgba(0, 70, 30, 0.08),
                -5px -5px 12px rgba(255, 255, 255, 0.9);
        }

        .secondary-btn:hover {
            transform: translateY(-2px);
        }

        /* Information Cards */

        .features1 {
            padding: 20px 7% 70px;
        }

        .features1-grid {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .features1-card {
            background: #f4faf5;
            padding: 30px 25px;
            text-align: center;
            border-radius: 20px;
            box-shadow:
                8px 8px 20px rgba(0, 70, 30, 0.08),
                -8px -8px 20px rgba(255, 255, 255, 0.9);
        }

        .features1-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #e0f0e3;
            color: #2e7d32;
            font-size: 24px;
        }

        .features1-card h3 {
            color: #2b5f39 !important;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .features1-card p {
            color: #718077;
            font-size: 13px;
            line-height: 1.6;
        }
        html.dark-mode .navbar, 
        html[data-theme="dark"] .navbar  {
            background: #0b3a2b ;
        }

         html.dark-mode  .features1,
        html[data-theme="dark"]  .features1{
            color: #142922 !important;
            background: #0b3a2b ;
        }

        html.dark-mode .footer,
        html[data-theme="dark"] .footer{
            background: #1a201e !important;
        }

        /* Footer */

        footer {
            text-align: center;
            padding: 25px;
            color: #7c8b81;
            background: #fefffe !important;
            font-size: 12px;
        }

        /* Responsive */

        @media (max-width: 800px) {
            .hero1 h1 {
                font-size: 38px;
            }

            .features1-grid {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
        }

        @media (max-width: 500px) {
            .navbar {
                padding: 15px 5%;
            }

            .brand-text span {
                display: none;
            }

            .hero1 {
                padding: 45px 5%;
            }

            .hero1 h1 {
                font-size: 32px;
            }

            .hero1 p {
                font-size: 15px;
            }

            .hero1-logo {
                width: 500px;
                height: 500px;
            }
        }

        :root {
            --forest: #063c30;
            --forest-2: #075b46;
            --green: #07835e;
            --mint: #36c99a;
            --ink: #142336;
            --muted: #718096;
            --line: #e3e9ee;
            --canvas: #f7f9fc;
        }

        body {
            background: var(--canvas);
            color: var(--ink);
        }

        .navbar {
            padding: 14px max(7%, calc((100% - 1200px) / 2));
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 1px 0 var(--line);
        }

        .brand img {
            width: 42px;
            height: 42px;
        }

        .brand-text h2 {
            color: var(--forest);
            font-size: 15px;
            letter-spacing: .04em;
        }

        .brand-text span {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: .04em;
        }

        .login-btn,
        .primary-btn {
            background: var(--green);
            box-shadow: 0 8px 18px rgba(7, 131, 94, 0.18);
        }

        .login-btn:hover,
        .primary-btn:hover {
            background: var(--forest-2);
        }

        .hero1 {
            min-height: 0;
            padding: 38px 7% 52px;
        }

        .hero1-content {
            position: relative;
            display: grid;
            width: min(1600px, 100%);
            max-width: 1600px;
            min-height: 410px;
            grid-template-columns: minmax(0, 1.1fr) minmax(300px, .9fr);
            align-items: center;
            gap: 30px;
            overflow: hidden;
            padding: 54px clamp(30px, 6vw, 78px);
            border-radius: 28px;
            background: linear-gradient(112deg, #063c30 0%, #075b46 60%, #0a8061 100%);
            text-align: left;
            box-shadow: 0 20px 45px rgba(6, 60, 48, .16);
           
        }

        .hero1-content::before,
        .hero1-content::after {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .hero1-content::before {
            top: -210px;
            right: -105px;
            width: 470px;
            height: 470px;
        }

        .hero1-content::after {
            right: 20px;
            bottom: -310px;
            width: 500px;
            height: 500px;
        }

        .hero1-copy {
            position: relative;
            z-index: 2;
        }

        .hero1-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 19px;
            padding: 8px 12px;
            border: 1px solid rgba(161, 234, 208, .28);
            border-radius: 30px;
            background: rgba(255, 255, 255, .08);
            color: #a1ead0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .hero1-eyebrow svg {
            width: 15px;
            height: 15px;
        }

        .hero1 h1 {
            max-width: 620px;
            margin-bottom: 17px;
            color: #fff;
            font-size: clamp(34px, 4.5vw, 54px);
            letter-spacing: -.045em;
            line-height: 1.08;
        }

        .hero1 h1 span {
            display: block;
            margin-top: 7px;
            color: #8be0bd;
        }

        .hero1 p {
            max-width: 510px;
            margin: 0 0 27px;
            color: #d2ece3;
            font-size: 15px;
            line-height: 1.75;
        }

        .hero1-buttons {
            justify-content: flex-start;
            gap: 12px;
        }

        .primary-btn,
        .secondary-btn {
            display: inline-flex;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 20px;
            border-radius: 11px;
            font-size: 13px;
        }

        .primary-btn {
            background: #36c99a;
            color: #063c30;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .12);
        }

        .primary-btn:hover {
            background: #69dfb5;
        }

        .primary-btn svg {
            width: 16px;
            height: 16px;
        }

        .secondary-btn {
            border: 1px solid rgba(255, 255, 255, .25);
            background: rgba(255, 255, 255, .08);
            color: #fff;
            box-shadow: none;
        }

        .secondary-btn:hover {
            background: rgba(255, 255, 255, .15);
        }

        .hero1-art {
            position: relative;
            z-index: 1;
            display: grid;
            min-height: 290px;
            place-items: center;
        }

        .hero1-logo {
            position: relative;
            z-index: 1;
            width: min(250px, 70%);
            height: 250px;
            margin: 0;
            padding: 22px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .94);
            filter: drop-shadow(0 18px 22px rgba(0, 0, 0, .18));
            animation: logo-float 5s ease-in-out infinite;
        }

        .orbit {
            position: absolute;
            width: 290px;
            height: 290px;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 50%;
            animation: orbit-pulse 5s ease-in-out infinite;
        }

        .orbit::before,
        .orbit::after {
            position: absolute;
            border-radius: 50%;
            background: #00ffae;
            content: "";
        }

        .orbit::before {
            top: 33px;
            right: 35px;
            width: 12px;
            height: 12px;
        }

        .orbit::after {
            bottom: 37px;
            left: 28px;
            width: 8px;
            height: 8px;
            background: #38f687;
        }

        .float-icon {
            position: absolute;
            z-index: 2;
            display: grid;
            width: 54px;
            height: 54px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 17px;
            background: rgba(255, 255, 255, .12);
            color: #b6f2dc;
            box-shadow: 0 12px 24px rgba(0, 0, 0, .14);
            backdrop-filter: blur(8px);
            animation: icon-float 4s ease-in-out infinite;
        }

        .float-icon svg {
            width: 25px;
            height: 25px;
        }

        .float-icon--top {
            top: 28px;
            right: 8%;
        }

        .float-icon--bottom {
            bottom: 31px;
            left: 8%;
            animation-delay: -1.6s;
        }

        .features1 {
            padding: 10px 7% 58px;
        }

        .features1-heading {
            margin: 0 auto 23px;
            text-align: center;
        }

        .features1-heading span {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .features1-heading h2 {
            margin-top: 7px;
            color: var(--ink);
            font-size: clamp(22px, 3vw, 28px);
            letter-spacing: -.03em;
        }

        .features1-grid {
            max-width: 1200px;
            gap: 16px;
        }

        .features1-card {
            padding: 27px 25px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(20, 35, 54, .04);
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .features1-card:hover {
            transform: translateY(-4px);
            border-color: #b8dfcf;
            box-shadow: 0 14px 28px rgba(20, 35, 54, .08);
        }

        .features1-icon {
            width: 48px;
            height: 48px;
            margin-bottom: 19px;
            border-radius: 13px;
            background: #e9fbf3;
            color: #087a56;
        }

        .features1-icon svg {
            width: 23px;
            height: 23px;
            stroke: currentColor;
        }

        .features1-card h3 {
            color: #243448;
            font-size: 15px;
        }

        .features1-card p {
            color: var(--muted);
            font-size: 12px;
        }

        footer {
            padding: 20px;
            border-top: 1px solid var(--line);
            background: #fff;
            color: #8190a2;
            font-size: 11px;
        }

        .login-btn:focus-visible,
        .primary-btn:focus-visible,
        .secondary-btn:focus-visible {
            outline: 3px solid #36c99a;
            outline-offset: 3px;
        }

        @keyframes logo-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes icon-float {
            0%, 100% { transform: translateY(0) rotate(-4deg); }
            50% { transform: translateY(-9px) rotate(4deg); }
        }

        @keyframes orbit-pulse {
            0%, 100% { transform: scale(1); opacity: .7; }
            50% { transform: scale(1.05); opacity: 1; }
        }

        @media (max-width: 800px) {
            .hero1 {
                padding-top: 28px;
                padding-bottom: 38px;
            }

            .hero1-content {
                min-height: 0;
                grid-template-columns: 1fr;
                gap: 4px;
                padding: 42px clamp(24px, 7vw, 55px) 25px;
            }

            .hero1-copy {
                text-align: center;
            }

            .hero1 h1,
            .hero1 p {
                margin-right: auto;
                margin-left: auto;
            }

            .hero1-buttons {
                justify-content: center;
            }

            .hero1-art {
                min-height: 230px;
            }

            .hero1-logo {
                width: 190px;
                height: 190px;
            }

            .orbit {
                width: 230px;
                height: 230px;
            }

            .float-icon--top {
                top: 14px;
                right: 20%;
            }

            .float-icon--bottom {
                bottom: 16px;
                left: 19%;
            }
        }

        @media (max-width: 500px) {
            .navbar {
                padding: 12px 5%;
            }

            .brand img {
                width: 80px;
                height: 80px;
            }

            .brand-text h2 {
                font-size: 13px;
            }

            .brand-text span {
                display: block;
                font-size: 9px;
            }

            .login-btn {
                padding: 10px 16px;
            }

            .hero1 {
                padding: 20px 4% 30px;
            }

            .hero1-content {
                padding: 34px 20px 20px;
                border-radius: 21px;
            }

            .hero1 h1 {
                font-size: 34px;
            }

            .hero1 p {
                font-size: 13px;
            }

            .hero1-buttons {
                gap: 9px;
            }

            .primary-btn,
            .secondary-btn {
                padding: 12px 14px;
                font-size: 12px;
            }

            .hero1-art {
                min-height: 205px;
            }

            .hero1-logo {
                width: 165px;
                height: 165px;
            }

            .orbit {
                width: 200px;
                height: 200px;
            }

            .float-icon {
                width: 45px;
                height: 45px;
            }

            .float-icon--top {
                right: 10%;
            }

            .float-icon--bottom {
                left: 9%;
            }

            .features1 {
                padding-right: 5%;
                padding-left: 5%;
            }

            .features1-grid {
                gap: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }

 html.dark-mode .hero1,
html[data-theme="dark"] .hero1 {
    background: linear-gradient(110deg, #05261c 100%) !important;
    
}
html.dark-mode .hero1 h2,
html[data-theme="dark"] .hero1 h2 {
    color: #b9d8ce !important;
}
html.dark-mode .hero1-date,
html[data-theme="dark"] .hero1-date {
    background: #0b3a2b !important;
    border-color: #2a3a33 !important;
    color: #36c99a !important;
}

html.dark-mode .features1, 
html[data-theme="dark"] .features1{
    background-color: #05261c !important;
}

html.dark-mode .features1-card h3, 
html[data-theme="dark"] .features1-card h3{
    color: #05261c !important;
}

html.dark-mode .features1-card p, 
html[data-theme="dark"] .features1-card p{
    color: #05261c !important;
}

html.dark-mode .hero1-buttons .primary-btn,  
html[data-theme="dark"] .hero1-buttons .primary-btn,  .login-btn{
    background-color: #05261c !important;
}

html.dark-mode  .login-btn,
html[data-theme="dark"].login-btn{
    background-color: #05261c !important;
}



    </style>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>

<body>

    <!-- Navigation -->

    <nav class="navbar">

        <div class="brand">

            <img
                src="{{ asset('images/logo.png') }}"
                alt="KFHI Logo"
            >

            <div class="brand-text">
                <h2>KFHI-CMS</h2>
                <span>Child Management System</span>
            </div>

        </div>

        <a href="{{ route('login') }}" class="login-btn">
            Login
        </a>

    </nav>


    <!-- Hero Section -->

    <section class="hero1">

        <div class="hero1-content">

            <div class="hero1-copy">
                <div class="hero1-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 3 4.5 6v5.2c0 4.6 3.2 8.4 7.5 9.8 4.3-1.4 7.5-5.2 7.5-9.8V6L12 3Z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                    Secure, caring, connected
                </div>

                <h1>
                    KFHI
                    <span>Child Management System</span>
                </h1>

                <p>
                    A secure digital platform designed to manage children's
                    information, identification, attendance, events and
                    follow-up activities efficiently and securely.
                </p>

                <div class="hero1-buttons">
                    <a href="{{ route('login') }}" class="primary-btn">
                        Login to System
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>
                    </a>

                    
                </div>
            </div>

            <div class="hero1-art" aria-hidden="true">
                <div class="orbit"></div>
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt=""
                    class="hero1-logo"
                >
                <div class="float-icon float-icon--top">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 21s-8-4.4-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.6-8 11-8 11Z"/>
                        <path d="M8.5 12h2l1-2.5 1.5 5 1-2.5h1.5"/>
                    </svg>
                </div>
                <div class="float-icon float-icon--bottom">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3.5 20v-1.5A4.5 4.5 0 0 1 8 14h2a4.5 4.5 0 0 1 4.5 4.5V20"/>
                        <path d="M16 11a3 3 0 1 0 0-6M17 14h1a3.5 3.5 0 0 1 3.5 3.5V20"/>
                    </svg>
                </div>
            </div>

        </div>

    </section>


    <!-- Features -->

    <section class="features1" id="features1">

        <div class="features1-heading">
            <span>Built for better care</span>
            <h2>Everything in one place</h2>
        </div>

        <div class="features1-grid">

            <div class="features1-card">

                <div class="features1-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <path d="M14 14h3v3h-3zM20 14v2M17 20h4M20 18v3"/>
                    </svg>
                </div>

                <h3>
                    Secure QR Identification
                </h3>

                <p>
                    Quickly identify registered children using
                    secure QR technology without exposing sensitive
                    personal information.
                </p>

            </div>


            <div class="features1-card">

                <div class="features1-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18M8 15l2.5 2.5L16 12"/>
                    </svg>
                </div>

                <h3>
                    Attendance Management
                </h3>

                <p>
                    Record and manage children's attendance for
                    KFHI events and activities efficiently.
                </p>

            </div>


            <div class="features1-card">

                <div class="features1-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="8" r="3.5"/>
                        <path d="M2.5 20v-1.5A4.5 4.5 0 0 1 7 14h4a4.5 4.5 0 0 1 4.5 4.5V20M19 8v6M16 11h6"/>
                    </svg>
                </div>

                <h3>
                    Child Information
                </h3>

                <p>
                    Maintain organized child, guardian, event and
                    follow-up information in one secure system.
                </p>

            </div>

        </div>

    </section>


    <!-- Footer -->

    <footer class="footer">
        © {{ date('Y') }} KFHI Child Management System.
        All rights reserved.
    </footer>

</body>
</html>