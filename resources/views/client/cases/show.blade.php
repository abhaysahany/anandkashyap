@extends('layouts.client')
@section('title', 'Case Progress')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Case {{ $case->case_no }} - {{ $case->title }}</h4></div></div></div>
<div class="card"><div class="card-body">
    <p><strong>Court:</strong> {{ $case->court_name }} | <strong>Type:</strong> {{ $case->case_type }} | <strong>Stage:</strong> {{ $case->stage }} | <strong>Status:</strong> {{ $case->case_status }}</p>
    <p><strong>Description:</strong> {{ $case->description }}</p>
</div></div>
<div class="card"><div class="card-body">
    <h5>Case Progress &amp; Dates</h5>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Date</th><th>Type</th><th>Details</th><th>Comments</th><th>Status</th></tr></thead>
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
                <tr><td colspan="5" class="text-center text-muted">No progress entries yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
