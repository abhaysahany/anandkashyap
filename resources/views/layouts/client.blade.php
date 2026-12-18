<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Client Panel') | Anand Kashyap &amp; Associates</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/logo/favicon-32x32.png') }}">
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="light-style" />
    <link href="{{ asset('admin-assets/css/app-dark.min.css') }}" rel="stylesheet" type="text/css" id="dark-style" />
    @stack('styles')
</head>
<body class="loading" data-layout-config='{"leftSideBarTheme":"dark","layoutBoxed":false,"leftSidebarCondensed":false,"leftSidebarScrollable":false,"darkMode":false,"showRightSidebarOnStart":false}' style="zoom:95%">
    <div class="wrapper">
        <div class="leftside-menu">
            <a href="{{ route('client.dashboard') }}" class="logo text-center logo-light">
                <span class="logo-lg"><img src="{{ asset('admin-assets/images/logo.png') }}" alt="" height="34"></span>
                <span class="logo-sm"><img src="{{ asset('admin-assets/images/logo.png') }}" alt="" height="20"></span>
            </a>
            <a href="{{ route('client.dashboard') }}" class="logo text-center logo-dark">
                <span class="logo-lg"><img src="{{ asset('admin-assets/images/logo.png') }}" alt="" height="34"></span>
                <span class="logo-sm"><img src="{{ asset('admin-assets/images/logo.png') }}" alt="" height="20"></span>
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
                    <ul class="list-unstyled topbar-menu float-end mb-0">
                        <li class="dropdown notification-list topbar-dropdown">
                            <span class="nav-link fw-bold">
                                {{ auth('client')->user()->name ?? 'Client' }}
                            </span>
                        </li>
                    </ul>
                    <button class="button-menu-mobile open-left">
                        <i class="mdi mdi-menu"></i>
                    </button>
                </div>

                <div class="container-fluid">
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
        <script>swal('Success!', @json(session('success')), 'success');</script>
    @endif
    @if(session('error'))
        <script>swal('Error!', @json(session('error')), 'error');</script>
    @endif

    @stack('scripts')
</body>
</html>
