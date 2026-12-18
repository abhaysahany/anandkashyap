<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseDetail;
use App\Models\CourtName;
use App\Models\TaskDetail;
use App\Models\TaskType;
use App\Services\SmsService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $filter = (string) $request->query('filter', 'today');
        $search = trim((string) $request->query('q', ''));
        $perPage = $this->resolvePerPage($request);
        $today = now()->toDateString();

        $tasks = TaskDetail::query()
            ->when($filter === 'today', fn ($q) => $q->whereDate('due_date', $today))
            ->when($filter === 'upcoming', fn ($q) => $q->whereDate('due_date', '>', $today)->where('status', 'open'))
            ->when($filter === 'pending', fn ($q) => $q->whereNotNull('due_date')->where('due_date', '>', '1900-01-01')->whereDate('due_date', '<', $today)->where('status', 'open'))
            ->when($filter === 'finished', fn ($q) => $q->where('status', 'closed'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('case_no', 'like', "%{$search}%")
                        ->orWhere('case_title', 'like', "%{$search}%")
                        ->orWhere('client_mobile', 'like', "%{$search}%")
                        ->orWhere('task_details', 'like', "%{$search}%")
                        ->orWhere('court', 'like', "%{$search}%")
                        ->orWhere('task_comments', 'like', "%{$search}%");
                });
            })
            ->orderBy('due_date', $filter === 'upcoming' ? 'asc' : 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.tasks.index', compact('tasks', 'filter', 'search', 'perPage'));
    }

    public function create(): View
    {
        $selectedCase = null;
        if (old('case_no')) {
            $selectedCase = CaseDetail::where('case_no', old('case_no'))->first();
        }

        $taskTypes = TaskType::orderBy('task_type')->get();
        $priorities = $this->taskPrioritiesFromDatabase();

        return view('admin.tasks.create', compact('selectedCase', 'taskTypes', 'priorities'));
    }

    public function lookupByFileNo(Request $request): JsonResponse
    {
        $fileNo = trim((string) $request->query('file_no', ''));
        if ($fileNo === '') {
            return response()->json([
                'found' => false,
                'message' => 'Please enter a File No to search.',
            ], 422);
        }

        $case = CaseDetail::where('file_no', $fileNo)->first();

        if (! $case) {
            return response()->json([
                'found' => false,
                'message' => "No case record found for File No: {$fileNo}.",
            ]);
        }

        return response()->json([
            'found' => true,
            'case' => [
                'file_no' => $case->file_no,
                'case_no' => $case->case_no,
                'title' => $case->title ?: 'N/A',
                'case_date' => $case->case_date ? $case->case_date->format('Y-m-d') : 'N/A',
                'client_name' => $case->client_name ?: 'N/A',
                'client_mobile' => $case->client_mobile ?: 'N/A',
                'court_name' => $case->court_name ?: 'N/A',
                'case_type' => $case->case_type ?: 'N/A',
                'police_station' => trim((string) $case->police_station) ?: 'N/A',
                'sections' => trim((string) $case->sections) ?: 'N/A',
                'act' => trim((string) $case->act) ?: 'N/A',
                'stage' => trim((string) $case->stage) ?: 'N/A',
                'case_status' => $case->case_status ?: 'N/A',
            ],
        ]);
    }

    public function store(Request $request, SmsService $sms): RedirectResponse
    {
        $data = $request->validate([
            'due_date' => ['required', 'date'],
            'task_details' => ['required', 'string'],
            'assigned_to' => ['nullable', 'string', 'max:100'],
            'task_type' => ['required', 'string', 'max:100'],
            'task_priority' => ['required', 'string', 'max:100'],
            'case_no' => ['required', 'string', 'max:50'],
            'task_comments' => ['nullable', 'string', 'max:255'],
        ]);

        $case = CaseDetail::where('case_no', $data['case_no'])->first();

        TaskDetail::create([
            'create_date' => now()->toDateString(),
            'due_date' => $data['due_date'],
            'task_details' => $data['task_details'],
            'assigned_to' => $data['assigned_to'] ?? (auth('admin')->user()->user_name ?? 'Admin'),
            'task_type' => $data['task_type'],
            'task_priority' => $data['task_priority'],
            'case_no' => $data['case_no'],
            'case_title' => $case?->title ?? '',
            'court' => $case?->court_name ?? '',
            'client_mobile' => $case?->client_mobile ?? '',
            'task_comments' => $data['task_comments'] ?? '',
            'status' => 'open',
        ]);

        $smsNote = '';
        $mobile = preg_replace('/\D/', '', (string) ($case?->client_mobile ?? '')) ?? '';

        if ($data['task_type'] === 'Date' && strlen($mobile) === 10) {
            $courtInitial = CourtName::where('court_name', $case->court_name)->value('initial')
                ?: ($case->court_name ?: 'Court');
            $formattedDate = Carbon::parse($data['due_date'])->format('d-M-Y');

            $sent = $sms->sendCaseDateReminder(
                $mobile,
                $courtInitial,
                $case->case_no,
                (string) $case->title,
                $formattedDate
            );

            $smsNote = $sent
                ? ' Case date SMS sent to client.'
                : ' (Note: SMS could not be dispatched; check logs).';
        }

        $targetFilter = Carbon::parse($data['due_date'])->isFuture() ? 'upcoming' : 'today';

        return redirect()
            ->route('admin.tasks.index', ['filter' => $targetFilter])
            ->with('success', 'Task added successfully.'.$smsNote);
    }

    public function edit(TaskDetail $task): View
    {
        $taskTypes = TaskType::orderBy('task_type')->get();
        $priorities = $this->taskPrioritiesFromDatabase();

        return view('admin.tasks.edit', compact('task', 'taskTypes', 'priorities'));
    }

    /**
     * Fetch distinct task priorities from the database (excluding placeholder values).
     */
    private function taskPrioritiesFromDatabase()
    {
        return TaskDetail::query()
            ->whereNotNull('task_priority')
            ->where('task_priority', '!=', '')
            ->where('task_priority', '!=', 'Select Task Priority')
            ->distinct()
            ->orderBy('task_priority')
            ->pluck('task_priority');
    }

    public function update(Request $request, TaskDetail $task): RedirectResponse
    {
        $data = $request->validate([
            'due_date' => ['required', 'date'],
            'task_details' => ['required', 'string'],
            'task_type' => ['required', 'string', 'max:100'],
            'task_priority' => ['required', 'string', 'max:100'],
            'task_comments' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['open', 'closed', 'cancelled'])],
        ]);

        $task->update([
            'due_date' => $data['due_date'],
            'task_details' => $data['task_details'],
            'task_type' => $data['task_type'],
            'task_priority' => $data['task_priority'],
            'task_comments' => $data['task_comments'] ?? '',
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.tasks.index', ['filter' => 'today'])->with('success', 'Task updated successfully.');
    }
}
