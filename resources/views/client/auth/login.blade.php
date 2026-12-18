<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Client Login | Anand Kashyap &amp; Associates</title>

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
        .aka-pwd-wrap {
            position: relative;
        }
        .aka-pwd-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--aka-muted);
            cursor: pointer;
            padding: 6px;
        }
        .aka-pwd-toggle:hover {
            color: var(--aka-navy);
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
                <div class="aka-eyebrow aka-eyebrow--light">Client Portal</div>
                <h1 style="color: var(--aka-white); font-size: clamp(1.9rem, 3vw, 2.7rem); margin-bottom: 16px;">
                    Secure Access to Your Case &amp; Fee Records.
                </h1>
                <p style="color: rgba(255, 255, 255, 0.78); font-size: 1rem;">
                    Sign in with your registered mobile number and password to view active case summaries, scheduled hearings, tasks, and payment history.
                </p>
            </div>

            <div style="font-size: 0.84rem; color: rgba(255, 255, 255, 0.65);">
                <a href="{{ route('public.home') }}" style="color: var(--aka-gold); font-weight: 600;">
                    <i class="fas fa-arrow-left"></i> Return to Public Website
                </a>
            </div>
        </aside>

        <main class="aka-login-panel">
            <div class="aka-login-card">
                <div class="aka-eyebrow">Client Sign In</div>
                <h2 style="font-size: 1.8rem; margin-bottom: 8px;">Welcome Back</h2>
                <p style="font-size: 0.92rem; margin-bottom: 24px;">Enter your Mobile and Password to access the Client Panel.</p>

                @if(session('success'))
                    <div class="aka-alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="aka-alert-error">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('client.login.submit') }}" method="POST">
                    @csrf
                    <div class="aka-field" style="margin-bottom: 18px;">
                        <label for="mobile">Registered Mobile Number</label>
                        <input class="aka-input" type="text" id="mobile" name="mobile" placeholder="Enter Mobile Number" value="{{ old('mobile') }}" required autofocus>
                    </div>

                    <div class="aka-field" style="margin-bottom: 18px;">
                        <label for="password">Password</label>
                        <div class="aka-pwd-wrap">
                            <input type="password" id="password" class="aka-input" placeholder="Enter your password" name="password" required style="padding-right: 44px;">
                            <button type="button" class="aka-pwd-toggle" id="password-eye" aria-label="Toggle password visibility">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; font-size: 0.88rem;">
                        <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; color: var(--aka-text);">
                            <input type="checkbox" id="checkbox-signin" name="remember">
                            <span>Remember me</span>
                        </label>
                        <a href="{{ route('client.password.request') }}" style="color: var(--aka-gold-dark); font-weight: 600;">Forgot Password?</a>
                    </div>

                    <button class="aka-btn aka-btn--navy" type="submit" style="width: 100%;">
                        <i class="fas fa-lock"></i> Sign In to Client Portal
                    </button>
                </form>

                <div style="margin-top: 26px; padding-top: 18px; border-top: 1px solid var(--aka-border); text-align: center; font-size: 0.82rem; color: var(--aka-muted);">
                    <div style="margin-bottom: 6px;">
                        <a href="{{ route('public.contact') }}" style="color: var(--aka-gold-dark); font-weight: 600;">Need Help? Contact Chambers</a>
                    </div>
                    &copy; {{ date('Y') }} Anand Kashyap &amp; Associates
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('password-eye');
            const pwd = document.getElementById('password');
            if (btn && pwd) {
                btn.addEventListener('click', function () {
                    const isHidden = pwd.getAttribute('type') === 'password';
                    pwd.setAttribute('type', isHidden ? 'text' : 'password');
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-eye', !isHidden);
                        icon.classList.toggle('fa-eye-slash', isHidden);
                    }
                });
            }
        })();
    </script>
</body>
</html>
