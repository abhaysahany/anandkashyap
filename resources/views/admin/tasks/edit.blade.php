@extends('layouts.admin')
@section('title', 'Update Task')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Update Task ({{ $task->case_no }})</h4></div></div></div>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.tasks.update', $task) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label">Due Date *</label><input type="date" name="due_date" class="form-control" value="{{ optional($task->due_date)->format('Y-m-d') }}" required></div>
            <div class="col-md-4 mb-3"><label class="form-label">Task Type *</label>
                <select name="task_type" class="form-select" required>
                    @foreach($taskTypes as $t)<option value="{{ $t->task_type }}" {{ $task->task_type === $t->task_type ? 'selected' : '' }}>{{ $t->task_type }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3"><label class="form-label">Status *</label>
                <select name="status" class="form-select">
                    <option value="open" {{ $task->status === 'open' ? 'selected' : '' }}>open</option>
                    <option value="closed" {{ $task->status === 'closed' ? 'selected' : '' }}>closed</option>
                    <option value="cancelled" {{ $task->status === 'cancelled' ? 'selected' : '' }}>cancelled</option>
                </select>
            </div>
            <div class="col-md-4 mb-3"><label class="form-label">Priority *</label>
                <select name="task_priority" class="form-select" required>
                    @foreach($priorities as $prio)
                        <option value="{{ $prio }}" {{ $task->task_priority === $prio ? 'selected' : '' }}>{{ $prio }}</option>
                    @endforeach
                    @if($task->task_priority && !$priorities->contains($task->task_priority))
                        <option value="{{ $task->task_priority }}" selected>{{ $task->task_priority }}</option>
                    @endif
                </select>
            </div>
            <div class="col-md-8 mb-3"><label class="form-label">Comments</label><input type="text" name="task_comments" class="form-control" value="{{ $task->task_comments }}"></div>
            <div class="col-12 mb-3"><label class="form-label">Task Details *</label><textarea name="task_details" class="form-control" required>{{ $task->task_details }}</textarea></div>
        </div>
        <button class="btn btn-primary" type="submit">Update Task</button>
    </form>
</div></div>
@endsection
