@extends('layouts.admin')
@section('title', 'Case Stages')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Case Stages</h4></div></div></div>
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h5 class="mb-3">Add Case Stage</h5>
            <form method="POST" action="{{ route('admin.masters.case-stages.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="case_type">Case Type *</label>
                    <select id="case_type" name="case_type" class="form-select" required>
                        <option value="" {{ old('case_type') ? '' : 'selected' }} disabled>Select Case Type</option>
                        @foreach($caseTypes as $ct)
                            <option value="{{ $ct->case_type }}" {{ old('case_type') === $ct->case_type ? 'selected' : '' }}>{{ $ct->case_type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="case_stage">Case Stage *</label>
                    <input type="text" id="case_stage" name="case_stage" class="form-control" placeholder="Enter Case Stage" value="{{ old('case_stage') }}" required>
                </div>
                <button class="btn btn-primary" type="submit">Add</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h5 class="header-title mb-0">Case Stages List</h5>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead><tr><th>#</th><th>Case Type</th><th>Case Stage</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                <td>{{ $item->case_type }}</td>
                                <td>{{ $item->case_stage }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.masters.case-stages.destroy', $item) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No case stages found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-admin.pagination-footer :paginator="$items" />
        </div></div>
    </div>
</div>
@endsection
