
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KFHI-CMS | Login</title>

    <style>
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            display: grid;
            min-height: 100vh;
            place-items: center;
            overflow-x: hidden;
            padding: 32px;
            background:
                radial-gradient(circle at 10% 12%, rgba(54, 201, 154, .1), transparent 26%),
                var(--canvas);
            color: var(--ink);
        }

        .login-container {
            width: min(100%, 1020px);
        }

        .login-card {
            display: grid;
            min-height: 610px;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border: 1px solid rgba(227, 233, 238, .8);
            border-radius: 26px;
            background: #fff;
            box-shadow: 0 24px 70px rgba(20, 35, 54, .12);
        }

        .login-visual {
            position: relative;
            display: flex;
            min-height: 100%;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 34px;
            background: linear-gradient(145deg, var(--forest) 0%, var(--forest-2) 62%, #0a8061 100%);
            color: #fff;
        }

        .login-visual::before,
        .login-visual::after {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .login-visual::before {
            top: -185px;
            right: -160px;
            width: 450px;
            height: 450px;
        }

        .login-visual::after {
            right: -100px;
            bottom: -230px;
            width: 480px;
            height: 480px;
        }

        .visual-brand,
        .visual-copy,
        .visual-art,
        .visual-caption {
            position: relative;
            z-index: 1;
        }

        .visual-brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .visual-brand img {
            width: 43px;
            height: 43px;
            padding: 4px;
            border-radius: 12px;
            background: #fff;
            object-fit: contain;
        }

        .visual-brand strong,
        .visual-brand small {
            display: block;
        }

        .visual-brand strong {
            font-size: 13px;
            letter-spacing: .06em;
        }

        .visual-brand small {
            margin-top: 4px;
            color: #a1ead0;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .1em;
        }

        .visual-art {
            display: grid;
            min-height: 250px;
            place-items: center;
        }

        .visual-logo {
            position: relative;
            z-index: 1;
            width: 174px;
            height: 174px;
            padding: 17px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 18px 38px rgba(0, 0, 0, .2);
            object-fit: contain;
            animation: logo-float 5s ease-in-out infinite;
        }

        .visual-orbit {
            position: absolute;
            width: 245px;
            height: 245px;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 50%;
            animation: orbit-pulse 5s ease-in-out infinite;
        }

        .visual-orbit::before,
        .visual-orbit::after {
            position: absolute;
            border-radius: 50%;
            background: var(--mint);
            content: "";
        }

        .visual-orbit::before {
            top: 27px;
            right: 32px;
            width: 11px;
            height: 11px;
        }

        .visual-orbit::after {
            bottom: 31px;
            left: 24px;
            width: 8px;
            height: 8px;
            background: #f6bd38;
        }

        .visual-icon {
            position: absolute;
            z-index: 2;
            display: grid;
            width: 49px;
            height: 49px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 15px;
            background: rgba(255, 255, 255, .12);
            color: #b6f2dc;
            box-shadow: 0 10px 24px rgba(0, 0, 0, .16);
            backdrop-filter: blur(8px);
            animation: icon-float 4s ease-in-out infinite;
        }

        .visual-icon svg {
            width: 23px;
            height: 23px;
        }

        .visual-icon--one {
            top: 19px;
            right: 11%;
        }

        .visual-icon--two {
            bottom: 20px;
            left: 9%;
            animation-delay: -1.6s;
        }

        .visual-copy .eyebrow {
            margin-bottom: 11px;
            color: #a1ead0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .visual-copy h2 {
            max-width: 340px;
            font-size: clamp(24px, 3vw, 34px);
            letter-spacing: -.04em;
            line-height: 1.15;
        }

        .visual-copy p {
            max-width: 350px;
            margin-top: 12px;
            color: #d2ece3;
            font-size: 12px;
            line-height: 1.7;
        }

        .visual-caption {
            margin-top: 24px;
            color: #8ab8a9;
            font-size: 10px;
        }

        .login-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 54px clamp(32px, 5vw, 62px);
        }

        .form-mark {
            display: grid;
            width: 43px;
            height: 43px;
            margin-bottom: 23px;
            place-items: center;
            border-radius: 13px;
            background: #e9fbf3;
            color: var(--green);
        }

        .form-mark svg {
            width: 22px;
            height: 22px;
        }

        .title {
            color: var(--ink);
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -.04em;
        }

        .subtitle {
            margin-top: 8px;
            margin-bottom: 28px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #34465b;
            font-size: 12px;
            font-weight: 700;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            width: 18px;
            height: 18px;
            transform: translateY(-50%);
            color: #8795a6;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            min-height: 48px;
            padding: 13px 14px 13px 42px;
            border: 1px solid var(--line);
            border-radius: 11px;
            outline: none;
            background: #fbfcfd;
            color: var(--ink);
            font-size: 13px;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .form-group input::placeholder {
            color: #9aa6b4;
        }

        .form-group input:focus {
            border-color: var(--green);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(7, 131, 94, .12);
        }

        .input-wrap:focus-within .input-icon {
            color: var(--green);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 1px 0 22px;
            color: #657488;
            font-size: 12px;
            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--green);
        }

        .login-button {
            display: flex;
            width: 100%;
            min-height: 49px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 11px;
            background: var(--green);
            color: #fff;
            box-shadow: 0 9px 18px rgba(7, 131, 94, .18);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease, transform .2s ease;
        }

        .login-button:hover {
            transform: translateY(-1px);
            background: var(--forest-2);
        }

        .login-button svg {
            width: 17px;
            height: 17px;
        }

        .error-message {
            margin-bottom: 19px;
            padding: 12px 14px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fff1f1;
            color: #b42318;
            font-size: 12px;
            line-height: 1.5;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 21px;
            color: #197859;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-home:hover {
            color: var(--forest);
            text-decoration: underline;
        }

        .back-home svg {
            width: 15px;
            height: 15px;
        }

        .footer-text {
            margin-top: 27px;
            padding-top: 18px;
            border-top: 1px solid #edf0f3;
            color: #8b98a9;
            font-size: 10px;
        }

        .login-button:focus-visible,
        .back-home:focus-visible {
            outline: 3px solid var(--mint);
            outline-offset: 3px;
        }

        @keyframes logo-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes icon-float {
            0%, 100% { transform: translateY(0) rotate(-4deg); }
            50% { transform: translateY(-8px) rotate(4deg); }
        }

        @keyframes orbit-pulse {
            0%, 100% { transform: scale(1); opacity: .7; }
            50% { transform: scale(1.05); opacity: 1; }
        }

        @media (max-width: 760px) {
            body {
                padding: 20px;
            }

            .login-card {
                max-width: 520px;
                min-height: 0;
                grid-template-columns: 1fr;
                margin: auto;
            }

            .login-visual {
                min-height: 335px;
                padding: 24px 28px;
            }

            .visual-art {
                position: absolute;
                top: 62px;
                right: 12px;
                width: 210px;
                min-height: 210px;
                opacity: .9;
            }

            .visual-logo {
                width: 124px;
                height: 124px;
                padding: 12px;
            }

            .visual-orbit {
                width: 180px;
                height: 180px;
            }

            .visual-icon {
                width: 40px;
                height: 40px;
            }

            .visual-icon svg {
                width: 19px;
                height: 19px;
            }

            .visual-copy {
                max-width: 55%;
                margin-top: auto;
            }

            .visual-copy h2 {
                font-size: 24px;
            }

            .visual-copy p {
                font-size: 11px;
            }

            .visual-caption {
                margin-top: 15px;
            }

            .login-content {
                padding: 34px clamp(26px, 8vw, 48px);
            }

            .form-mark {
                margin-bottom: 17px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
            }

            .login-card {
                border-radius: 20px;
            }

            .login-visual {
                min-height: 300px;
                padding: 20px;
            }

            .visual-art {
                top: 50px;
                right: 0;
                width: 175px;
                min-height: 180px;
            }

            .visual-logo {
                width: 108px;
                height: 108px;
            }

            .visual-orbit {
                width: 158px;
                height: 158px;
            }

            .visual-icon--one {
                top: 4px;
                right: 7%;
            }

            .visual-icon--two {
                bottom: 3px;
                left: 3%;
            }

            .visual-copy {
                max-width: 62%;
            }

            .visual-copy h2 {
                font-size: 21px;
            }

            .visual-copy p {
                font-size: 10px;
            }

            .visual-caption {
                font-size: 9px;
            }

            .login-content {
                padding: 29px 23px;
            }

            .title {
                font-size: 25px;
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
    </style>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <section class="login-visual" aria-label="KFHI Child Management System">
            <div class="visual-brand">
                <img src="{{ asset('images/logo.png') }}" alt="">
                <div>
                    <strong>KFHI CHILD</strong>
                    <small>MANAGEMENT SYSTEM</small>
                </div>
            </div>

            <div class="visual-art" aria-hidden="true">
                <div class="visual-orbit"></div>
                <img src="{{ asset('images/logo.png') }}" alt="" class="visual-logo">
                <div class="visual-icon visual-icon--one">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 21s-8-4.4-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.6-8 11-8 11Z"/>
                        <path d="M8.5 12h2l1-2.5 1.5 5 1-2.5h1.5"/>
                    </svg>
                </div>
                <div class="visual-icon visual-icon--two">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3.5 20v-1.5A4.5 4.5 0 0 1 8 14h2a4.5 4.5 0 0 1 4.5 4.5V20"/>
                        <path d="M16 11a3 3 0 1 0 0-6M17 14h1a3.5 3.5 0 0 1 3.5 3.5V20"/>
                    </svg>
                </div>
            </div>

            <div class="visual-copy">
                <p class="eyebrow">Secure, caring, connected</p>
                <h2>Supporting every child's journey.</h2>
                <p>A trusted place to coordinate information, attendance and follow-up care.</p>
            </div>

            <p class="visual-caption">A secure digital platform for better care.</p>
        </section>

        <section class="login-content" aria-labelledby="login-title">
            <div class="form-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3 4.5 6v5.2c0 4.6 3.2 8.4 7.5 9.8 4.3-1.4 7.5-5.2 7.5-9.8V6L12 3Z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>

            <h1 class="title" id="login-title">Welcome back</h1>

            <p class="subtitle">
                Sign in to KFHI Child Management System
            </p>

            @if ($errors->any())
                <div class="error-message" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                @if(session('enumerator_invite'))
                    <input type="hidden" name="enumerator_invite" value="{{ session('enumerator_invite') }}">
                @endif

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                        </svg>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Enter your username"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 1 1 8 0v3M12 14v3"/>
                        </svg>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                    </div>
                </div>

                <label class="remember">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >
                    Remember me
                </label>

                <button type="submit" class="login-button">
                    Sign in
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </button>
            </form>

            <a href="{{ route('home') }}" class="back-home">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6M9 12h12"/>
                </svg>
                Back to Home
            </a>

            <p class="footer-text">
                KFHI Child Management System
            </p>
        </section>

    </div>

</div>

</body>
</html>
