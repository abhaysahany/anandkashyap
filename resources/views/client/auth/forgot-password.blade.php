<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Client Forgot Password | Anand Kashyap &amp; Associates</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/logo/favicon-32x32.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aka-premium.css') }}">

    <style>
        .aka-login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: var(--aka-bg);
        }
        .aka-login-brand {
            position: relative;
            background: var(--aka-navy);
            color: var(--aka-white);
            padding: 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }
        .aka-login-brand::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, rgba(11, 18, 32, 0.94), rgba(17, 24, 39, 0.85));
        }
        .aka-login-brand > * {
            position: relative;
            z-index: 2;
        }
        .aka-login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 32px;
        }
        .aka-login-card {
            width: 100%;
            max-width: 440px;
            background: var(--aka-white);
            border: 1px solid var(--aka-border);
            border-top: 3px solid var(--aka-gold);
            border-radius: var(--radius-sm);
            padding: 42px 36px;
            box-shadow: var(--shadow-md);
        }
        @media (max-width: 991px) {
            .aka-login-shell {
                grid-template-columns: 1fr;
            }
            .aka-login-brand {
                padding: 36px 24px;
                min-height: 240px;
            }
        }
        @media (max-width: 575px) {
            .aka-login-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <div class="aka-login-shell">
        <aside class="aka-login-brand" style="background-image: url('{{ asset('assets/images/header/13_header.jpg') }}');">
            <div>
                <a href="{{ route('public.home') }}" style="display: inline-block;">
                    <img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates" style="height: 48px;">
                </a>
            </div>

            <div style="max-width: 480px; margin: 36px 0;">
                <div class="aka-eyebrow aka-eyebrow--light">Client Portal Recovery</div>
                <h1 style="color: var(--aka-white); font-size: clamp(1.9rem, 3vw, 2.7rem); margin-bottom: 16px;">
                    Reset Your Client Portal Password.
                </h1>
                <p style="color: rgba(255, 255, 255, 0.78); font-size: 1rem;">
                    Enter your registered email address to receive a new auto-generated password by email.
                </p>
            </div>

            <div style="font-size: 0.84rem; color: rgba(255, 255, 255, 0.65);">
                <a href="{{ route('client.login') }}" style="color: var(--aka-gold); font-weight: 600;">
                    <i class="fas fa-arrow-left"></i> Back to Client Sign In
                </a>
            </div>
        </aside>

        <main class="aka-login-panel">
            <div class="aka-login-card">
                <div class="aka-eyebrow">Member Recovery</div>
                <h2 style="font-size: 1.8rem; margin-bottom: 8px;">Forgot Password</h2>
                <p style="font-size: 0.92rem; margin-bottom: 24px;">
                    Enter your registered email address and a new password will be sent to your email.
                </p>

                @if(session('success'))
                    <div class="aka-alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="aka-alert-error">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('client.password.reset') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="aka-field" style="margin-bottom: 20px;">
                        <label for="email">Registered Email Address</label>
                        <input class="aka-input" type="email" id="email" name="email" placeholder="Enter your registered email" value="{{ old('email') }}" required autofocus>
                    </div>

                    <button class="aka-btn aka-btn--navy" type="submit" style="width: 100%;">
                        <i class="fas fa-key"></i> Reset Password
                    </button>
                </form>

                <div style="margin-top: 26px; padding-top: 18px; border-top: 1px solid var(--aka-border); text-align: center; font-size: 0.84rem;">
                    <a href="{{ route('client.login') }}" style="color: var(--aka-navy); font-weight: 600;">
                        <i class="fas fa-arrow-left"></i> Return to Client Login
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
