@extends('layouts.client')
@section('title', 'Dashboard')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Welcome, {{ $client->name }}</h4></div></div></div>

<div class="row">
    <div class="col-md-3">
        <div class="card widget-flat"><div class="card-body">
            <h5 class="text-muted fw-normal mt-0">My Cases</h5>
            <h3 class="mt-2">{{ $cases->count() }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card widget-flat"><div class="card-body">
            <h5 class="text-muted fw-normal mt-0">Total Fee</h5>
            <h3 class="mt-2">₹{{ number_format($totalFee, 2) }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card widget-flat"><div class="card-body">
            <h5 class="text-muted fw-normal mt-0">Paid Fee</h5>
            <h3 class="mt-2 text-success">₹{{ number_format($totalReceived, 2) }}</h3>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card widget-flat"><div class="card-body">
            <h5 class="text-muted fw-normal mt-0">Due Balance</h5>
            <h3 class="mt-2 text-danger">₹{{ number_format($duePayment, 2) }}</h3>
        </div></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card"><div class="card-body">
            <h4 class="header-title mb-3">My Cases</h4>
            <table class="table table-sm table-bordered">
                <thead><tr><th>Case No</th><th>Title</th><th>Court</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($cases as $case)
                        <tr>
                            <td><a href="{{ route('client.cases.show', $case) }}">{{ $case->case_no }}</a></td>
                            <td>{{ $case->title }}</td>
                            <td>{{ $case->court_name }}</td>
                            <td><span class="badge bg-info">{{ $case->case_status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No cases found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div></div>
    </div>

    <div class="col-lg-6">
        <div class="card"><div class="card-body">
            <h4 class="header-title mb-3">Upcoming Hearing / Task Dates</h4>
            <table class="table table-sm table-bordered">
                <thead><tr><th>Date</th><th>Case No</th><th>Type</th><th>Details</th></tr></thead>
                <tbody>
                    @forelse($upcomingDates as $task)
                        <tr>
                            <td>{{ optional($task->due_date)->format('d-M-Y') }}</td>
                            <td>{{ $task->case_no }}</td>
                            <td>{{ $task->task_type }}</td>
                            <td>{{ Str::limit($task->task_details, 40) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No upcoming dates.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
</div>
@endsection
