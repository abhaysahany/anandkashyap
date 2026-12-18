@extends('layouts.admin')

@section('title', 'Cases')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Cases</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.cases.create') }}" class="btn btn-primary btn-sm">
                    <i class="uil-plus me-1"></i> Add New Case
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h4 class="header-title mb-0">Cases Table</h4>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            <form method="GET" class="d-flex align-items-center gap-2" style="min-width: min(100%, 380px);">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search case no, title, client, file no...">
                <button class="btn btn-secondary text-nowrap" type="submit">Search</button>
                @if($search !== '')
                    <a href="{{ route('admin.cases.index', (int) $perPage !== 10 ? ['per_page' => $perPage] : []) }}" class="btn btn-secondary text-nowrap">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Date</th>
                        <th>File No</th>
                        <th>Title</th>
                        <th>Client Name</th>
                        <th>Mobile</th>
                        <th>Court</th>
                        <th>Case No</th>
                        <th>Case Type</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cases as $case)
                        <tr>
                            <td>{{ $cases->firstItem() + $loop->index }}</td>
                            <td class="text-nowrap">{{ $case->case_date ? $case->case_date->format('d-M-Y') : '-' }}</td>
                            <td>{{ $case->file_no ?: '-' }}</td>
                            <td class="fw-semibold">{{ $case->title ?: '-' }}</td>
                            <td>{{ $case->client_name ?: '-' }}</td>
                            <td>{{ $case->client_mobile ?: '-' }}</td>
                            <td>{{ $case->court_name ?: '-' }}</td>
                            <td>{{ $case->case_no ?: '-' }}</td>
                            <td>{{ $case->case_type ?: '-' }}</td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <a href="{{ route('admin.cases.edit', $case) }}" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="{{ route('admin.cases.show', $case) }}" class="btn btn-info btn-sm">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No cases found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination-footer :paginator="$cases" />
    </div>
</div>
@endsection
