@extends('layouts.admin')

@section('title', 'Add New Task')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Task Management</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.tasks.index', ['filter' => 'today']) }}" class="btn btn-secondary btn-sm">
                    <i class="uil-list-ul me-1"></i> View Tasks
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <!-- Top Search Bar: Search Case strictly by File No (AJAX so F5 refresh resets cleanly) -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-4" style="border-bottom: 1px solid var(--aka-border);">
            <div>
                <h4 class="header-title mb-1">Add New Task</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Enter the Case File Number and click Search to load case details.</p>
            </div>

            <form id="aka-task-search-form" class="d-flex align-items-center gap-2" style="min-width: min(100%, 420px);" autocomplete="off">
                <input
                    type="text"
                    id="aka-file-no-input"
                    name="file_no"
                    class="form-control"
                    placeholder="Enter File No"
                    value="{{ $selectedCase ? $selectedCase->file_no : '' }}"
                    autocomplete="off"
                    required
                    autofocus
                >
                <button type="submit" id="aka-file-search-btn" class="btn btn-primary text-nowrap">
                    <i class="uil-search me-1"></i> Search
                </button>
            </form>
        </div>

        <!-- Alert Area -->
        <div id="aka-task-alert" class="alert alert-warning d-none align-items-center" role="alert">
            <i class="uil-exclamation-triangle me-2 fs-4"></i>
            <div id="aka-task-alert-text"></div>
        </div>

        <!-- Empty Initial State -->
        <div id="aka-task-empty" class="text-center py-5 text-muted {{ $selectedCase ? 'd-none' : '' }}">
            <i class="uil-folder-search d-block mb-2" style="font-size: 2.4rem; color: var(--aka-gold-dark);"></i>
            <p class="mb-0">Enter a <strong>File No</strong> above and click <strong>Search</strong> to load the case record and create a task.</p>
        </div>

        <!-- Case Docket + Add Task Form -->
        <div id="aka-task-workspace" class="{{ $selectedCase ? '' : 'd-none' }}">
            <!-- Case Docket Summary -->
            <div class="p-4 mb-4 rounded" style="background: var(--aka-ivory); border: 1px solid rgba(197, 161, 108, 0.35); border-left: 4px solid var(--aka-gold);">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span id="docket-file-label" style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--aka-gold-dark);">
                        Case Docket Details &middot; File No: {{ $selectedCase->file_no ?? '' }}
                    </span>
                    <span id="docket-status-badge" class="badge {{ $selectedCase && strtolower($selectedCase->case_status) === 'open' ? 'bg-success' : 'bg-secondary' }}">
                        {{ $selectedCase->case_status ?? 'N/A' }}
                    </span>
                </div>

                <div class="row g-3" style="font-size: 0.9rem;">
                    <div class="col-md-6">
                        <div class="mb-2"><span class="text-muted">Case Title :</span> <strong class="text-dark" id="docket-title">{{ $selectedCase?->title ?: 'N/A' }}</strong></div>
                        <div class="mb-2"><span class="text-muted">Case Date :</span> <strong class="text-dark" id="docket-date">{{ $selectedCase?->case_date ? $selectedCase->case_date->format('Y-m-d') : 'N/A' }}</strong></div>
                        <div class="mb-2"><span class="text-muted">Client Details :</span> <strong class="text-dark" id="docket-client">{{ $selectedCase ? ($selectedCase->client_name . ' — ' . $selectedCase->client_mobile) : '' }}</strong></div>
                        <div class="mb-2"><span class="text-muted">Court Name :</span> <strong class="text-dark" id="docket-court">{{ $selectedCase?->court_name ?: 'N/A' }}</strong></div>
                        <div class="mb-0"><span class="text-muted">Case Type :</span> <strong class="text-dark" id="docket-type">{{ $selectedCase?->case_type ?: 'N/A' }}</strong></div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2"><span class="text-muted">Police Station :</span> <strong class="text-dark" id="docket-ps">{{ trim((string) $selectedCase?->police_station) ?: 'N/A' }}</strong></div>
                        <div class="mb-2"><span class="text-muted">Sections :</span> <strong class="text-dark" id="docket-sections">{{ trim((string) $selectedCase?->sections) ?: 'N/A' }}</strong></div>
                        <div class="mb-2"><span class="text-muted">Act :</span> <strong class="text-dark" id="docket-act">{{ trim((string) $selectedCase?->act) ?: 'N/A' }}</strong></div>
                        <div class="mb-2"><span class="text-muted">Stage :</span> <strong class="text-dark" id="docket-stage">{{ trim((string) $selectedCase?->stage) ?: 'N/A' }}</strong></div>
                        <div class="mb-0"><span class="text-muted">Case No :</span> <strong class="text-dark" id="docket-caseno">{{ $selectedCase?->case_no ?: 'N/A' }}</strong></div>
                    </div>
                </div>
            </div>

            <!-- Add Task Form -->
            <form method="POST" action="{{ route('admin.tasks.store') }}" autocomplete="off">
                @csrf
                <input type="hidden" id="form-case-no" name="case_no" value="{{ old('case_no', $selectedCase?->case_no ?? '') }}">

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="due_date">Task Due Date *</label>
                        <input type="date" id="due_date" name="due_date" class="form-control" value="{{ old('due_date', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="assigned_to">Task Assigned To</label>
                        <input type="text" id="assigned_to" name="assigned_to" class="form-control" placeholder="Enter Task Assigned To" value="{{ old('assigned_to', auth('admin')->user()->user_name ?? '') }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="task_priority">Priority *</label>
                        <select id="task_priority" name="task_priority" class="form-select" required>
                            <option value="">Select Task Priority</option>
                            @foreach($priorities as $prio)
                                <option value="{{ $prio }}" {{ old('task_priority') === $prio ? 'selected' : '' }}>{{ $prio }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="form-label" for="task_details">Task Details *</label>
                        <input type="text" id="task_details" name="task_details" class="form-control" placeholder="Enter Task Details" value="{{ old('task_details') }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label" for="task_type">Task Type *</label>
                        <select id="task_type" name="task_type" class="form-select" required>
                            <option value="">Select Task Type</option>
                            @foreach($taskTypes as $t)
                                <option value="{{ $t->task_type }}" {{ old('task_type') === $t->task_type ? 'selected' : '' }}>{{ $t->task_type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label" for="task_comments">Comments (Optional)</label>
                        <input type="text" id="task_comments" name="task_comments" class="form-control" placeholder="Additional notes or instructions" value="{{ old('task_comments') }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="uil-plus me-1"></i> Add Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('aka-task-search-form');
    const fileInput = document.getElementById('aka-file-no-input');
    const searchBtn = document.getElementById('aka-file-search-btn');
    const alertBox = document.getElementById('aka-task-alert');
    const alertText = document.getElementById('aka-task-alert-text');
    const emptyBox = document.getElementById('aka-task-empty');
    const workspace = document.getElementById('aka-task-workspace');

    if (!form) return;

    // Ensure browser back/forward or reload starts clean when no validation error
    @if(!$selectedCase)
        if (fileInput) fileInput.value = '';
    @endif

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const fileNo = (fileInput.value || '').trim();
        if (!fileNo) return;

        searchBtn.disabled = true;
        alertBox.classList.add('d-none');
        alertBox.classList.remove('d-flex');

        fetch('{{ route('admin.tasks.lookup') }}?file_no=' + encodeURIComponent(fileNo), {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then((res) => res.json())
        .then((data) => {
            if (!data.found) {
                workspace.classList.add('d-none');
                emptyBox.classList.add('d-none');
                alertText.textContent = data.message || 'Case not found.';
                alertBox.classList.remove('d-none');
                alertBox.classList.add('d-flex');
                return;
            }

            const c = data.case;
            document.getElementById('docket-file-label').textContent = 'Case Docket Details · File No: ' + c.file_no;
            const badge = document.getElementById('docket-status-badge');
            badge.textContent = c.case_status;
            badge.className = 'badge ' + (c.case_status.toLowerCase() === 'open' ? 'bg-success' : 'bg-secondary');

            document.getElementById('docket-title').textContent = c.title;
            document.getElementById('docket-date').textContent = c.case_date;
            document.getElementById('docket-client').textContent = c.client_name + ' — ' + c.client_mobile;
            document.getElementById('docket-court').textContent = c.court_name;
            document.getElementById('docket-type').textContent = c.case_type;
            document.getElementById('docket-ps').textContent = c.police_station;
            document.getElementById('docket-sections').textContent = c.sections;
            document.getElementById('docket-act').textContent = c.act;
            document.getElementById('docket-stage').textContent = c.stage;
            document.getElementById('docket-caseno').textContent = c.case_no;

            document.getElementById('form-case-no').value = c.case_no;

            emptyBox.classList.add('d-none');
            workspace.classList.remove('d-none');
        })
        .catch(() => {
            alertText.textContent = 'Unable to search case right now. Please try again.';
            alertBox.classList.remove('d-none');
            alertBox.classList.add('d-flex');
        })
        .finally(() => {
            searchBtn.disabled = false;
        });
    });
})();
</script>
@endpush
