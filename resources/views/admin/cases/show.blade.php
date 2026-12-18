@extends('layouts.admin')
@section('title', 'View Case Details')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Case: {{ $case->case_no }} - {{ $case->title }}</h4></div></div></div>
<div class="card"><div class="card-body">
    <p><strong>Client:</strong> {{ $case->client_name }} ({{ $case->client_mobile }}) | <strong>Court:</strong> {{ $case->court_name }} | <strong>Status:</strong> {{ $case->case_status }}</p>
    <p><strong>Type:</strong> {{ $case->case_type }} | <strong>Stage:</strong> {{ $case->stage }} | <strong>Police Station:</strong> {{ $case->police_station }}</p>
    <p><strong>Act / Sections:</strong> {{ $case->act }} {{ $case->sections }}</p>
    <p><strong>Description:</strong> {{ $case->description }}</p>
</div></div>

<div class="card"><div class="card-body">
    <h5>Case Tasks &amp; Dates</h5>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Due Date</th><th>Type</th><th>Details</th><th>Comments</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($tasks as $task)
                <tr>
                    <td>{{ optional($task->due_date)->format('d-M-Y') }}</td>
                    <td>{{ $task->task_type }}</td>
                    <td>{{ $task->task_details }}</td>
                    <td>{{ $task->task_comments }}</td>
                    <td>{{ $task->status }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">No tasks found for this case.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
