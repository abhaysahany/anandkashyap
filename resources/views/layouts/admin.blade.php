<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') | Anand Kashyap &amp; Associates</title>

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/images/logo/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/logo/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/logo/favicon-16x16.png') }}">
    <meta name="theme-color" content="#ffffff">

    <link href="{{ asset('admin-assets/css/vendor/jquery-jvectormap-1.2.2.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="light-style" />
    <link href="{{ asset('admin-assets/css/app-dark.min.css') }}" rel="stylesheet" type="text/css" id="dark-style" />
    <link href="{{ asset('admin-assets/css/vendor/dataTables.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/vendor/responsive.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/vendor/buttons.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('admin-assets/css/vendor/select.bootstrap4.css') }}" rel="stylesheet" type="text/css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap">
    <link href="{{ asset('admin-assets/css/aka-admin.css') }}?v={{ filemtime(public_path('admin-assets/css/aka-admin.css')) }}" rel="stylesheet" type="text/css" />
    @stack('styles')
</head>
<body class="loading" data-layout-config='{"leftSideBarTheme":"dark","layoutBoxed":false,"leftSidebarCondensed":false,"leftSidebarScrollable":false,"darkMode":false,"showRightSidebarOnStart":false}'>
    <div class="wrapper">
        <!-- Left Sidebar -->
        <div class="leftside-menu">
            <a href="{{ route('admin.dashboard') }}" class="logo text-center logo-light">
                <span class="logo-lg"><img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates" height="36"></span>
                <span class="logo-sm"><img src="{{ asset('assets/images/logo/favicon-32x32.png') }}" alt="AKA" height="24"></span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="logo text-center logo-dark">
                <span class="logo-lg"><img src="{{ asset('assets/images/logo/web_logo1.png') }}" alt="Anand Kashyap & Associates" height="36"></span>
                <span class="logo-sm"><img src="{{ asset('assets/images/logo/favicon-32x32.png') }}" alt="AKA" height="24"></span>
            </a>

            <div class="h-100" id="leftside-menu-container" data-simplebar>
                <ul class="side-nav">
                    <li class="side-nav-title side-nav-item">Dashboard</li>
                    <li class="side-nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="side-nav-link">
                            <i class="uil-dashboard"></i>
                            <span> Dashboard </span>
                        </a>
                    </li>

                    <li class="side-nav-title side-nav-item">Navigation</li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarMaster" aria-expanded="false" aria-controls="sidebarMaster" class="side-nav-link">
                            <i class="uil-circuit"></i>
                            <span> Master Creations </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarMaster">
                            <ul class="side-nav-second-level">
                                <li><a href="{{ route('admin.masters.case-types.index') }}">Case Types</a></li>
                                <li><a href="{{ route('admin.masters.case-stages.index') }}">Case Stages</a></li>
                                <li><a href="{{ route('admin.masters.courts.index') }}">Court Names</a></li>
                                <li><a href="{{ route('admin.masters.task-types.index') }}">Task Types</a></li>
                                <li><a href="{{ route('admin.masters.police-stations.index') }}">Police Stations</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarCases" aria-expanded="false" aria-controls="sidebarCases" class="side-nav-link">
                            <i class="uil-life-ring"></i>
                            <span> Cases Management </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarCases">
                            <ul class="side-nav-second-level">
                                <li><a href="{{ route('admin.clients.create') }}">Add New Client</a></li>
                                <li><a href="{{ route('admin.clients.index') }}">Client Details</a></li>
                                <li><a href="{{ route('admin.cases.create') }}">Add New Case</a></li>
                                <li><a href="{{ route('admin.cases.index') }}">Case Details</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarTasks" aria-expanded="false" aria-controls="sidebarTasks" class="side-nav-link">
                            <i class="uil-comments-alt"></i>
                            <span> Task Management </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarTasks">
                            <ul class="side-nav-second-level">
                                <li><a href="{{ route('admin.tasks.create') }}">Add New Task</a></li>
                                <li><a href="{{ route('admin.tasks.index', ['filter' => 'today']) }}">Today's Tasks</a></li>
                                <li><a href="{{ route('admin.tasks.index', ['filter' => 'upcoming']) }}">Upcoming Tasks</a></li>
                                <li><a href="{{ route('admin.tasks.index', ['filter' => 'pending']) }}">Pending Tasks</a></li>
                                <li><a href="{{ route('admin.tasks.index', ['filter' => 'finished']) }}">Finished Tasks</a></li>
                                <li><a href="{{ route('admin.tasks.index', ['filter' => 'all']) }}">Tasks Search</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarPayments" aria-expanded="false" aria-controls="sidebarPayments" class="side-nav-link">
                            <i class="uil-money-withdrawal"></i>
                            <span> Payment Management </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarPayments">
                            <ul class="side-nav-second-level">
                                <li><a href="{{ route('admin.payments.create-fee') }}">Add New Fee</a></li>
                                <li><a href="{{ route('admin.payments.receive') }}">Receive Payment</a></li>
                                <li><a href="{{ route('admin.payments.pending') }}">Pending Payments</a></li>
                                <li><a href="{{ route('admin.payments.received') }}">Received Payments</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a data-bs-toggle="collapse" href="#sidebarWebsite" aria-expanded="false" aria-controls="sidebarWebsite" class="side-nav-link">
                            <i class="uil-globe"></i>
                            <span> Website Management </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse" id="sidebarWebsite">
                            <ul class="side-nav-second-level">
                                <li><a href="{{ route('admin.gallery.index') }}">Gallery Images</a></li>
                                <li><a href="{{ route('admin.messages.index') }}">Website Messages</a></li>
                            </ul>
                        </div>
                    </li>

                    <li class="side-nav-item">
                        <a href="#" class="side-nav-link" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                            <i class="uil-exit"></i>
                            <span>Logout</span>
                        </a>
                        <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">
                <!-- Topbar -->
                <div class="navbar-custom">
                    <ul class="list-unstyled topbar-menu float-end mb-0 d-flex align-items-center gap-2 pe-3" style="height: 68px;">
                        <li>
                            <a href="{{ route('public.home') }}" target="_blank" class="btn btn-secondary btn-sm">
                                <i class="uil-external-link-alt me-1"></i> Website
                            </a>
                        </li>
                        <li class="dropdown notification-list topbar-dropdown">
                            <span class="aka-admin-topbar-badge">
                                <i class="uil-shield-check"></i>
                                <span>{{ auth('admin')->user()->user_name ?? 'Admin' }}</span>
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
                        <div class="col-md-6">
                            © {{ date('Y') }} Anand Kashyap &amp; Associates
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('admin-assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/app.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/vendor/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/vendor/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ asset('admin-assets/js/vendor/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('admin-assets/js/vendor/responsive.bootstrap4.min.js') }}"></script>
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
