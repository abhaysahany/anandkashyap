@extends('layouts.admin')
@section('title', 'Task Types')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Task Types</h4></div></div></div>
<div class="row">
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h5 class="mb-3">Add Task Type</h5>
            <form method="POST" action="{{ route('admin.masters.task-types.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="task_type">Task Type *</label>
                    <input type="text" id="task_type" name="task_type" class="form-control" placeholder="Enter Task Type" value="{{ old('task_type') }}" required>
                </div>
                <button class="btn btn-primary" type="submit">Add</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h5 class="header-title mb-0">Task Types List</h5>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm align-middle">
                    <thead><tr><th>#</th><th>Task Type</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $items->firstItem() + $loop->index }}</td>
                                <td>{{ $item->task_type }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.masters.task-types.destroy', $item) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No task types found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-admin.pagination-footer :paginator="$items" />
        </div></div>
    </div>
</div>
@endsection
