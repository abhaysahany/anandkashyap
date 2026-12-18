@extends('layouts.client')
@section('title', 'Case Summary')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Case Summary</h4></div></div></div>
<div class="card"><div class="card-body">
    <table class="table table-bordered table-sm">
        <thead><tr><th>Case No</th><th>File No</th><th>Title</th><th>Court</th><th>Type / Stage</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            @forelse($cases as $case)
                <tr>
                    <td>{{ $case->case_no }}</td>
                    <td>{{ $case->file_no }}</td>
                    <td>{{ $case->title }}</td>
                    <td>{{ $case->court_name }}</td>
                    <td>{{ $case->case_type }} / {{ $case->stage }}</td>
                    <td><span class="badge bg-info">{{ $case->case_status }}</span></td>
                    <td><a href="{{ route('client.cases.show', $case) }}" class="btn btn-sm btn-primary">Progress</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">No cases found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
