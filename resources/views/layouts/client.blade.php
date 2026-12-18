<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Client Panel') | Anand Kashyap &amp; Associates</title>

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/logo/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/logo/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/logo/favicon-16x16.png') }}">
    <meta name="theme-color" content="#ffffff">

    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="light-style" />
    <link href="{{ asset('admin-assets/css/app-dark.min.css') }}" rel="stylesheet" type="text/css" id="dark-style" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap">
    <link href="{{ asset('admin-assets/css/aka-admin.css') }}?v={{ filemtime(public_path('admin-assets/css/aka-admin.css')) }}" rel="stylesheet" type="text/css" />
    @stack('styles')
</head>
<body class="loading" data-layout-config='{"leftSideBarTheme":"dark","layoutBoxed":false,"leftSidebarCondensed":false,"leftSidebarScrollable":false,"darkMode":false,"showRightSidebarOnStart":false}'>
    <div class="wrapper">
        <div class="leftside-menu">
            <a href="{{ route('client.dashboard') }}" class="logo text-center logo-light">
                <span class="logo-lg"><img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates" height="36"></span>
                <span class="logo-sm"><img src="{{ asset('assets/images/logo/favicon-32x32.png') }}" alt="AKA" height="24"></span>
            </a>
            <a href="{{ route('client.dashboard') }}" class="logo text-center logo-dark">
                <span class="logo-lg"><img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates" height="36"></span>
                <span class="logo-sm"><img src="{{ asset('assets/images/logo/favicon-32x32.png') }}" alt="AKA" height="24"></span>
            </a>

            <div class="h-100" id="leftside-menu-container" data-simplebar>
                <ul class="side-nav">
                    <li class="side-nav-title side-nav-item">Client Portal</li>
                    <li class="side-nav-item">
                        <a href="{{ route('client.dashboard') }}" class="side-nav-link">
                            <i class="uil-dashboard"></i>
                            <span> Dashboard </span>
                        </a>
                    </li>
                    <li class="side-nav-item">
                        <a href="{{ route('client.cases.index') }}" class="side-nav-link">
                            <i class="uil-document-layout-center"></i>
                            <span> Case Summary </span>
                        </a>
                    </li>
                    <li class="side-nav-item">
                        <a href="{{ route('client.payments.summary') }}" class="side-nav-link">
                            <i class="uil-notes"></i>
                            <span> Payment Summary </span>
                        </a>
                    </li>
                    <li class="side-nav-item">
                        <a href="{{ route('client.payments.make') }}" class="side-nav-link">
                            <i class="uil-money-withdrawal"></i>
                            <span> Make Payment </span>
                        </a>
                    </li>
                    <li class="side-nav-item">
                        <a href="{{ route('client.password.edit') }}" class="side-nav-link">
                            <i class="uil-lock-alt"></i>
                            <span> Change Password </span>
                        </a>
                    </li>
                    <li class="side-nav-item">
                        <a href="#" class="side-nav-link" onclick="event.preventDefault(); document.getElementById('client-logout-form').submit();">
                            <i class="uil-exit"></i>
                            <span> Logout </span>
                        </a>
                        <form id="client-logout-form" action="{{ route('client.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">
                <div class="navbar-custom">
                    <ul class="list-unstyled topbar-menu float-end mb-0 d-flex align-items-center gap-2 pe-3" style="height: 68px;">
                        <li>
                            <a href="{{ route('public.home') }}" target="_blank" class="btn btn-secondary btn-sm">
                                <i class="uil-external-link-alt me-1"></i> Website
                            </a>
                        </li>
                        <li class="dropdown notification-list topbar-dropdown">
                            <span class="aka-admin-topbar-badge">
                                <i class="uil-user"></i>
                                <span>{{ auth('client')->user()->name ?? 'Client' }}</span>
                            </span>
                        </li>
                    </ul>
                    <button class="button-menu-mobile open-left">
                        <i class="mdi mdi-menu"></i>
                    </button>
                </div>

                <div class="container-fluid">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger mt-2">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">© {{ date('Y') }} Anand Kashyap &amp; Associates</div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('admin-assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/app.min.js') }}"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    @if(session('success'))
        <script>if (typeof swal === 'function') { swal('Success!', @json(session('success')), 'success'); }</script>
    @endif
    @if(session('error'))
        <script>if (typeof swal === 'function') { swal('Error!', @json(session('error')), 'error'); }</script>
    @endif

    @stack('scripts')
</body>
</html>
