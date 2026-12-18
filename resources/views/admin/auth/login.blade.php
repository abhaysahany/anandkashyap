<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Portal Sign In | Anand Kashyap &amp; Associates</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/logo/favicon-32x32.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aka-premium.css') }}">

    <style>
        .aka-admin-login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: var(--aka-bg);
        }
        .aka-admin-login-brand {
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
        .aka-admin-login-brand::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(145deg, rgba(11, 18, 32, 0.95), rgba(16, 24, 39, 0.86));
        }
        .aka-admin-login-brand > * {
            position: relative;
            z-index: 2;
        }
        .aka-admin-login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 44px 28px;
        }
        .aka-admin-login-card {
            width: 100%;
            max-width: 460px;
            background: var(--aka-white);
            border: 1px solid var(--aka-border);
            border-top: 3px solid var(--aka-gold);
            border-radius: var(--radius-sm);
            padding: 40px 36px;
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
        .aka-captcha-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .aka-captcha-box {
            border-radius: var(--radius-sm);
            overflow: hidden;
            line-height: 0;
            border: 1px solid rgba(197, 161, 108, 0.4);
            flex-shrink: 0;
        }
        .aka-captcha-refresh {
            height: 48px;
            padding: 0 14px;
            border: 1px solid var(--aka-border);
            background: var(--aka-ivory);
            color: var(--aka-navy);
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 0.82rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
        }
        .aka-captcha-refresh:hover {
            background: var(--aka-navy);
            color: var(--aka-gold);
            border-color: var(--aka-navy);
        }
        @media (max-width: 991px) {
            .aka-admin-login-shell {
                grid-template-columns: 1fr;
            }
            .aka-admin-login-brand {
                padding: 34px 24px;
                min-height: 220px;
            }
        }
        @media (max-width: 575px) {
            .aka-admin-login-card {
                padding: 28px 20px;
            }
            .aka-captcha-row {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="aka-admin-login-shell">
        <aside class="aka-admin-login-brand" style="background-image: url('{{ asset('assets/images/header/11_header.jpg') }}');">
            <div>
                <a href="{{ route('public.home') }}" style="display: inline-block;">
                    <img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates" style="height: 48px;">
                </a>
            </div>

            <div style="max-width: 480px; margin: 36px 0;">
                <div class="aka-eyebrow aka-eyebrow--light">Chambers Management System</div>
                <h1 style="color: var(--aka-white); font-size: clamp(1.9rem, 3vw, 2.7rem); margin-bottom: 16px;">
                    Practice Administration &amp; Case Operations.
                </h1>
                <p style="color: rgba(255, 255, 255, 0.78); font-size: 1rem;">
                    Authorized advocate &amp; staff access for managing clients, case dockets, hearing tasks, fee ledgers, and firm communications.
                </p>
            </div>

            <div style="font-size: 0.84rem; color: rgba(255, 255, 255, 0.65);">
                <a href="{{ route('public.home') }}" style="color: var(--aka-gold); font-weight: 600;">
                    <i class="fas fa-arrow-left"></i> Return to Public Website
                </a>
            </div>
        </aside>

        <main class="aka-admin-login-panel">
            <div class="aka-admin-login-card">
                <div class="aka-eyebrow">Admin Sign In</div>
                <h2 style="font-size: 1.8rem; margin-bottom: 8px;">Chambers Portal</h2>
                <p style="font-size: 0.92rem; margin-bottom: 22px;">Enter your credentials and security captcha to continue.</p>

                @if(session('success'))
                    <div class="aka-alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="aka-alert-error">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="aka-field" style="margin-bottom: 16px;">
                        <label for="username">Username or Email</label>
                        <input class="aka-input" type="text" id="username" name="username" placeholder="Enter username or email" value="{{ old('username') }}" required autofocus>
                    </div>

                    <div class="aka-field" style="margin-bottom: 16px;">
                        <label for="password">Password</label>
                        <div class="aka-pwd-wrap">
                            <input type="password" id="password" class="aka-input" placeholder="Enter your password" name="password" required style="padding-right: 44px;">
                            <button type="button" class="aka-pwd-toggle" id="password-eye" aria-label="Toggle password visibility">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="aka-field" style="margin-bottom: 18px;">
                        <label for="captcha">Security Captcha *</label>
                        <div class="aka-captcha-row">
                            <div class="aka-captcha-box" id="aka-captcha-container">
                                {!! $captchaSvg !!}
                            </div>
                            <button type="button" class="aka-captcha-refresh" id="aka-captcha-refresh" title="Refresh Security Captcha">
                                <i class="fas fa-sync-alt"></i>
                                <span>Refresh</span>
                            </button>
                        </div>
                        <input class="aka-input" type="text" id="captcha" name="captcha" placeholder="Enter the 5-character code above" maxlength="10" required style="text-transform: uppercase; letter-spacing: 0.14em; font-weight: 600;">
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px; font-size: 0.88rem;">
                        <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; color: var(--aka-text);">
                            <input type="checkbox" id="checkbox-signin" name="remember">
                            <span>Remember me</span>
                        </label>
                        <a href="{{ route('admin.password.request') }}" style="color: var(--aka-gold-dark); font-weight: 600;">Forgot Password?</a>
                    </div>

                    <button class="aka-btn aka-btn--navy" type="submit" style="width: 100%;">
                        <i class="fas fa-shield-alt"></i> Sign In to Admin Panel
                    </button>
                </form>

                <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid var(--aka-border); text-align: center; font-size: 0.82rem; color: var(--aka-muted);">
                    &copy; {{ date('Y') }} Anand Kashyap &amp; Associates
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const eyeBtn = document.getElementById('password-eye');
            const pwdInput = document.getElementById('password');
            if (eyeBtn && pwdInput) {
                eyeBtn.addEventListener('click', function () {
                    const isHidden = pwdInput.getAttribute('type') === 'password';
                    pwdInput.setAttribute('type', isHidden ? 'text' : 'password');
                    const icon = eyeBtn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-eye', !isHidden);
                        icon.classList.toggle('fa-eye-slash', isHidden);
                    }
                });
            }

            const refreshBtn = document.getElementById('aka-captcha-refresh');
            const captchaBox = document.getElementById('aka-captcha-container');
            const captchaInput = document.getElementById('captcha');
            if (refreshBtn && captchaBox) {
                refreshBtn.addEventListener('click', function () {
                    refreshBtn.disabled = true;
                    fetch('{{ route('admin.captcha') }}?t=' + Date.now(), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then((res) => res.text())
                    .then((svg) => {
                        captchaBox.innerHTML = svg;
                        if (captchaInput) {
                            captchaInput.value = '';
                            captchaInput.focus();
                        }
                    })
                    .finally(() => {
                        refreshBtn.disabled = false;
                    });
                });
            }
        })();
    </script>
</body>
</html>
