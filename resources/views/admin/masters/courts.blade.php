@extends('layouts.admin')
@section('title', 'Court Names')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Court Names</h4></div></div></div>
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h5 class="mb-3">Add Court</h5>
            <form method="POST" action="{{ route('admin.masters.courts.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="court_name">Court Name *</label>
                    <input type="text" id="court_name" name="court_name" class="form-control" placeholder="Enter Court Name" value="{{ old('court_name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="initial">Initial *</label>
                    <input type="text" id="initial" name="initial" class="form-control" placeholder="Enter Court Initial (e.g. ACJM)" value="{{ old('initial') }}" maxlength="10" required>
                </div>
                <button class="btn btn-primary" type="submit">Add</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h5 class="header-title mb-0">Courts List</h5>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead><tr><th>#</th><th>Court Name</th><th>Initial</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                <td>{{ $item->court_name }}</td>
                                <td>{{ $item->initial }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.masters.courts.destroy', $item) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No courts found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-admin.pagination-footer :paginator="$items" />
        </div></div>
    </div>
</div>
@endsection
