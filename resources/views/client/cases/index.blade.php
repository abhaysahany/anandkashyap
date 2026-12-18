@extends('layouts.client')
@section('title', 'Case Summary')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Case Summary</h4></div></div></div>
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <h4 class="header-title mb-0">Cases List</h4>
        <x-admin.per-page :per-page="$perPage" />
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead><tr><th>S.No</th><th>Case No</th><th>File No</th><th>Title</th><th>Court</th><th>Type / Stage</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($cases as $case)
                    <tr>
                        <td>{{ $cases->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $case->case_no }}</td>
                        <td>{{ $case->file_no }}</td>
                        <td>{{ $case->title }}</td>
                        <td>{{ $case->court_name }}</td>
                        <td>{{ $case->case_type }} / {{ $case->stage }}</td>
                        <td><span class="badge bg-info text-dark">{{ $case->case_status }}</span></td>
                        <td><a href="{{ route('client.cases.show', $case) }}" class="btn btn-sm btn-primary">Progress</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No cases found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-admin.pagination-footer :paginator="$cases" />
</div></div>
@endsection
