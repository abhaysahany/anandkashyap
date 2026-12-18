@extends('layouts.admin')

@section('title', 'Chambers Dashboard')

@section('content')
<div class="aka-admin-hero">
    <div>
        <h3>Chambers Operations Overview</h3>
        <p>Anand Kashyap &amp; Associates &middot; {{ now()->format('l, d F Y') }}</p>
    </div>
    <div class="aka-admin-quick-actions">
        <a href="{{ route('admin.cases.create') }}" class="btn btn-gold btn-sm">
            <i class="uil-plus me-1"></i> New Case
        </a>
        <a href="{{ route('admin.clients.create') }}" class="btn btn-secondary btn-sm">
            <i class="uil-user-plus me-1"></i> New Client
        </a>
        <a href="{{ route('admin.tasks.create') }}" class="btn btn-secondary btn-sm">
            <i class="uil-clipboard-notes me-1"></i> Add Task
        </a>
        <a href="{{ route('admin.payments.receive') }}" class="btn btn-secondary btn-sm">
            <i class="uil-rupee-sign me-1"></i> Receive Payment
        </a>
    </div>
</div>

<!-- Row 1: Core Practice KPIs -->
<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Clients</span>
                    <span class="aka-kpi-icon"><i class="uil-users-alt"></i></span>
                </div>
                <div class="aka-kpi-value">{{ number_format($stats['tot_client']) }}</div>
                <p class="aka-kpi-sub">Active Clients: <strong class="text-success">{{ number_format($stats['tot_act_client']) }}</strong></p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Cases</span>
                    <span class="aka-kpi-icon"><i class="uil-briefcase-alt"></i></span>
                </div>
                <div class="aka-kpi-value">{{ number_format($stats['tot_cases']) }}</div>
                <p class="aka-kpi-sub">Open Dockets: <strong class="text-primary">{{ number_format($stats['tot_open_cases']) }}</strong></p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Today's Tasks</span>
                    <span class="aka-kpi-icon"><i class="uil-calender"></i></span>
                </div>
                <div class="aka-kpi-value">{{ number_format($stats['today_task']) }}</div>
                <p class="aka-kpi-sub">
                    Upcoming: <strong>{{ number_format($stats['upcoming_task']) }}</strong> &middot;
                    Pending: <strong class="text-danger">{{ number_format($stats['pending_task']) }}</strong>
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Total Received</span>
                    <span class="aka-kpi-icon"><i class="uil-money-bill"></i></span>
                </div>
                <div class="aka-kpi-value">₹{{ number_format($stats['tot_pay'], 2) }}</div>
                <p class="aka-kpi-sub">Total Billed Fee: <strong>₹{{ number_format($stats['tot_fee'], 2) }}</strong></p>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Monthly & Communications KPIs -->
<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Web Inquiries</span>
                    <span class="aka-kpi-icon"><i class="uil-envelope-alt"></i></span>
                </div>
                <div class="aka-kpi-value">{{ number_format($stats['new_msg']) }} New</div>
                <p class="aka-kpi-sub">Total: {{ number_format($stats['tot_msg']) }} (Today: {{ number_format($stats['today_msg']) }})</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Finished Tasks</span>
                    <span class="aka-kpi-icon"><i class="uil-check-circle"></i></span>
                </div>
                <div class="aka-kpi-value">{{ number_format($stats['finish_task']) }}</div>
                <p class="aka-kpi-sub">Completed &amp; closed tasks</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">This Month Fee</span>
                    <span class="aka-kpi-icon"><i class="uil-file-plus-alt"></i></span>
                </div>
                <div class="aka-kpi-value">₹{{ number_format($stats['month_fee'], 2) }}</div>
                <p class="aka-kpi-sub">Current month billed</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">This Month Received</span>
                    <span class="aka-kpi-icon"><i class="uil-wallet"></i></span>
                </div>
                <div class="aka-kpi-value">₹{{ number_format($stats['month_pay'], 2) }}</div>
                <p class="aka-kpi-sub">Current month collected</p>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Recent Cases & Today's Tasks -->
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 class="header-title mb-0">Recent Cases</h4>
                    <a href="{{ route('admin.cases.index') }}" class="btn btn-secondary btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered mb-0">
                        <thead>
                            <tr><th>Case No</th><th>Title</th><th>Client</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($recentCases as $case)
                                <tr>
                                    <td><a href="{{ route('admin.cases.show', $case) }}" class="fw-semibold">{{ $case->case_no }}</a></td>
                                    <td>{{ $case->title }}</td>
                                    <td>{{ $case->client_name }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $case->case_status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No cases found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h4 class="header-title mb-0">Today's Tasks</h4>
                    <a href="{{ route('admin.tasks.index', ['filter' => 'today']) }}" class="btn btn-secondary btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered mb-0">
                        <thead>
                            <tr><th>Case No</th><th>Type</th><th>Details</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($todayTasks as $task)
                                <tr>
                                    <td class="fw-semibold">{{ $task->case_no }}</td>
                                    <td>{{ $task->task_type }}</td>
                                    <td>{{ Str::limit($task->task_details, 40) }}</td>
                                    <td><span class="badge bg-warning text-dark">{{ $task->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No tasks due today.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
