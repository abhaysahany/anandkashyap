@extends('layouts.admin')

@php
    $filterLabels = [
        'today' => "Today's Task",
        'upcoming' => 'Upcoming Task',
        'pending' => 'Pending Task',
        'finished' => 'Finished Task',
        'all' => 'Task Search',
    ];
    $heading = $filterLabels[$filter] ?? (ucfirst($filter) . ' Task');
@endphp

@section('title', $heading)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Task Management</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.tasks.create') }}" class="btn btn-primary btn-sm">
                    <i class="uil-plus me-1"></i> Add New Task
                </a>
            </div>
        </div>
    </div>
</div>

@if($filter === 'all')
    <!-- Task Search Filter Card -->
    <div class="card">
        <div class="card-body">
            <h4 class="header-title mb-3">Task Search</h4>
            <form method="GET" class="row g-2 align-items-end">
                <input type="hidden" name="filter" value="all">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                <div class="col-md-6">
                    <label class="form-label" for="task-search-q">Case No / Title / Task Details / Court</label>
                    <input type="text" id="task-search-q" name="q" value="{{ $search }}" class="form-control" placeholder="Enter Case No, Title, Mobile, Court or Keyword">
                </div>
                <div class="col-md-auto d-flex gap-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="uil-search me-1"></i> Search
                    </button>
                    @if($search !== '')
                        <a href="{{ route('admin.tasks.index', ['filter' => 'all'] + ((int) $perPage !== 10 ? ['per_page' => $perPage] : [])) }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h4 class="header-title mb-0">{{ $filter === 'all' ? 'Task Search Results' : $heading }}</h4>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            @if($filter !== 'all')
                <form method="GET" class="d-flex align-items-center gap-2" style="min-width: min(100%, 380px);">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search case no, title, mobile...">
                    <button class="btn btn-secondary text-nowrap" type="submit">Search</button>
                    @if($search !== '')
                        <a href="{{ route('admin.tasks.index', ['filter' => $filter] + ((int) $perPage !== 10 ? ['per_page' => $perPage] : [])) }}" class="btn btn-secondary text-nowrap">Reset</a>
                    @endif
                </form>
            @endif
        </div>

        <div class="table-responsive">
            @if($filter === 'finished')
                <table class="table table-bordered table-sm align-middle">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Date</th>
                            <th>Case No</th>
                            <th>Task Details</th>
                            <th>Priority</th>
                            <th>Assigned To</th>
                            <th>Task Comments</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>{{ $tasks->firstItem() + $loop->index }}</td>
                                <td class="text-nowrap">{{ $task->due_date ? $task->due_date->format('Y-m-d') : '-' }}</td>
                                <td>{{ $task->case_no ?: '-' }}</td>
                                <td>{{ $task->task_details ?: '-' }}</td>
                                <td>{{ $task->task_priority ?: '-' }}</td>
                                <td>{{ $task->assigned_to ?: '-' }}</td>
                                <td>{{ $task->task_comments ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">There is no data to display.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @elseif($filter === 'all')
                <table class="table table-bordered table-sm align-middle">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Create Date</th>
                            <th>Case No</th>
                            <th>Task Details</th>
                            <th>Task Comments</th>
                            <th>Court</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>{{ $tasks->firstItem() + $loop->index }}</td>
                                <td class="text-nowrap">{{ $task->create_date ? $task->create_date->format('d-M-Y') : '-' }}</td>
                                <td>{{ $task->case_no ?: '-' }}</td>
                                <td>{{ Str::limit($task->task_details, 60) ?: '-' }}</td>
                                <td>{{ $task->task_comments ?: '-' }}</td>
                                <td>{{ $task->court ?: '-' }}</td>
                                <td class="text-nowrap">{{ $task->due_date ? $task->due_date->format('d-M-Y') : '-' }}</td>
                                <td>
                                    <span class="badge {{ $task->status === 'closed' ? 'bg-success' : ($task->status === 'cancelled' ? 'bg-danger' : 'bg-info text-dark') }}">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.tasks.edit', $task) }}" class="btn btn-primary btn-sm">Update</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">No data available in table.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="table table-bordered table-sm align-middle">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Date</th>
                            <th>Case No</th>
                            <th>Case Title</th>
                            <th>Task Details</th>
                            <th>Priority</th>
                            <th>Assigned To</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>{{ $tasks->firstItem() + $loop->index }}</td>
                                <td class="text-nowrap">{{ $task->due_date ? $task->due_date->format('d-M-Y') : '-' }}</td>
                                <td>{{ $task->case_no ?: '-' }}</td>
                                <td class="fw-semibold">{{ $task->case_title ?: '-' }}</td>
                                <td>{{ Str::limit($task->task_details, 60) ?: '-' }}</td>
                                <td>{{ $task->task_priority ?: '-' }}</td>
                                <td>{{ $task->assigned_to ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.tasks.edit', $task) }}" class="btn btn-primary btn-sm">Update</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">There is no data to display.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        <x-admin.pagination-footer :paginator="$tasks" />
    </div>
</div>
@endsection
