@extends('layouts.client')
@section('title', 'Dashboard')
@section('content')
<div class="aka-admin-hero">
    <div>
        <h3>Welcome, {{ $client->name }}</h3>
        <p>Client Portal &middot; {{ now()->format('l, d F Y') }}</p>
    </div>
    <div class="aka-admin-quick-actions">
        <a href="{{ route('client.cases.index') }}" class="btn btn-gold btn-sm">
            <i class="uil-document-layout-center me-1"></i> Case Summary
        </a>
        <a href="{{ route('client.payments.summary') }}" class="btn btn-secondary btn-sm">
            <i class="uil-notes me-1"></i> Payment Summary
        </a>
        <a href="{{ route('client.payments.make') }}" class="btn btn-secondary btn-sm">
            <i class="uil-money-withdrawal me-1"></i> Make Payment
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">My Cases</span>
                    <span class="aka-kpi-icon"><i class="uil-briefcase-alt"></i></span>
                </div>
                <div class="aka-kpi-value">{{ number_format($cases->total()) }}</div>
                <p class="aka-kpi-sub">Total registered dockets</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Total Fee</span>
                    <span class="aka-kpi-icon"><i class="uil-file-plus-alt"></i></span>
                </div>
                <div class="aka-kpi-value">₹{{ number_format($totalFee, 2) }}</div>
                <p class="aka-kpi-sub">Total billed amount</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Paid Fee</span>
                    <span class="aka-kpi-icon"><i class="uil-money-bill"></i></span>
                </div>
                <div class="aka-kpi-value text-success">₹{{ number_format($totalReceived, 2) }}</div>
                <p class="aka-kpi-sub">Total received payments</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card aka-kpi-card">
            <div class="card-body">
                <div class="aka-kpi-top">
                    <span class="aka-kpi-label">Due Balance</span>
                    <span class="aka-kpi-icon"><i class="uil-wallet"></i></span>
                </div>
                <div class="aka-kpi-value text-danger">₹{{ number_format($duePayment, 2) }}</div>
                <p class="aka-kpi-sub">Outstanding balance</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <h4 class="header-title mb-0">My Cases</h4>
                        <x-admin.per-page :per-page="$casesPerPage" name="cases_per_page" page-name="cases_page" />
                    </div>
                    <a href="{{ route('client.cases.index') }}" class="btn btn-secondary btn-sm">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead><tr><th>S.No</th><th>Case No</th><th>Title</th><th>Court</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($cases as $case)
                                <tr>
                                    <td>{{ $cases->firstItem() + $loop->index }}</td>
                                    <td><a href="{{ route('client.cases.show', $case) }}" class="fw-semibold">{{ $case->case_no }}</a></td>
                                    <td>{{ $case->title }}</td>
                                    <td>{{ $case->court_name }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $case->case_status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No cases found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-admin.pagination-footer :paginator="$cases" />
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <h4 class="header-title mb-0">Upcoming Hearing / Task Dates</h4>
                    <x-admin.per-page :per-page="$datesPerPage" name="dates_per_page" page-name="dates_page" />
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle">
                        <thead><tr><th>S.No</th><th>Date</th><th>Case No</th><th>Type</th><th>Details</th></tr></thead>
                        <tbody>
                            @forelse($upcomingDates as $task)
                                <tr>
                                    <td>{{ $upcomingDates->firstItem() + $loop->index }}</td>
                                    <td class="text-nowrap">{{ optional($task->due_date)->format('d-M-Y') }}</td>
                                    <td class="fw-semibold">{{ $task->case_no }}</td>
                                    <td>{{ $task->task_type }}</td>
                                    <td>{{ Str::limit($task->task_details, 40) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">No upcoming dates.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-admin.pagination-footer :paginator="$upcomingDates" />
            </div>
        </div>
    </div>
</div>
@endsection
