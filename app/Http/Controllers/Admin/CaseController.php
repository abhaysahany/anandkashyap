<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseDetail;
use App\Models\CaseStage;
use App\Models\CaseType;
use App\Models\ClientDetail;
use App\Models\CourtName;
use App\Models\PoliceStation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $perPage = $this->resolvePerPage($request);

        $cases = CaseDetail::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('case_no', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('client_name', 'like', "%{$search}%")
                        ->orWhere('client_mobile', 'like', "%{$search}%")
                        ->orWhere('file_no', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.cases.index', compact('cases', 'search', 'perPage'));
    }

    public function create(): View
    {
        $clients = ClientDetail::orderBy('name')->get(['id', 'name', 'mobile']);
        $caseTypes = CaseType::orderBy('case_type')->get();
        $caseStages = CaseStage::orderBy('case_stage')->get();
        $courts = CourtName::orderBy('court_name')->get();
        $policeStations = PoliceStation::orderBy('station_name')->get();

        return view('admin.cases.create', compact('clients', 'caseTypes', 'caseStages', 'courts', 'policeStations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'file_no' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'client_mobile' => ['required', 'string', 'max:100'],
            'case_date' => ['required', 'date'],
            'court_name' => ['required', 'string', 'max:255'],
            'case_no' => ['required', 'string', 'max:50'],
            'case_type' => ['required', 'string', 'max:100'],
            'stage' => ['required', 'string', 'max:100'],
            'police_station' => ['nullable', 'string', 'max:255'],
            'sections' => ['nullable', 'string', 'max:255'],
            'act' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'case_status' => ['required', 'string', 'max:100'],
        ]);

        $client = ClientDetail::where('mobile', $data['client_mobile'])->first();

        CaseDetail::create([
            'file_no' => $data['file_no'],
            'title' => $data['title'],
            'client_mobile' => $data['client_mobile'],
            'client_name' => $client?->name ?? '',
            'case_date' => $data['case_date'],
            'court_name' => $data['court_name'],
            'case_no' => $data['case_no'],
            'case_type' => $data['case_type'],
            'stage' => $data['stage'],
            'police_station' => $data['police_station'] ?? '',
            'sections' => $data['sections'] ?? '',
            'act' => $data['act'] ?? '',
            'description' => $data['description'] ?? '',
            'case_status' => $data['case_status'],
        ]);

        return redirect()->route('admin.cases.index')->with('success', 'Case added successfully.');
    }

    public function show(Request $request, CaseDetail $case): View
    {
        $perPage = $this->resolvePerPage($request);
        $tasks = $case->tasks()->latest('due_date')->paginate($perPage)->withQueryString();

        return view('admin.cases.show', compact('case', 'tasks', 'perPage'));
    }

    public function edit(CaseDetail $case): View
    {
        $clients = ClientDetail::orderBy('name')->get(['id', 'name', 'mobile']);
        $caseTypes = CaseType::orderBy('case_type')->get();
        $caseStages = CaseStage::orderBy('case_stage')->get();
        $courts = CourtName::orderBy('court_name')->get();
        $policeStations = PoliceStation::orderBy('station_name')->get();

        return view('admin.cases.edit', compact('case', 'clients', 'caseTypes', 'caseStages', 'courts', 'policeStations'));
    }

    public function update(Request $request, CaseDetail $case): RedirectResponse
    {
        $data = $request->validate([
            'file_no' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'client_mobile' => ['required', 'string', 'max:100'],
            'case_date' => ['required', 'date'],
            'court_name' => ['required', 'string', 'max:255'],
            'case_no' => ['required', 'string', 'max:50'],
            'case_type' => ['required', 'string', 'max:100'],
            'stage' => ['required', 'string', 'max:100'],
            'police_station' => ['nullable', 'string', 'max:255'],
            'sections' => ['nullable', 'string', 'max:255'],
            'act' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'case_status' => ['required', 'string', 'max:100'],
        ]);

        $client = ClientDetail::where('mobile', $data['client_mobile'])->first();

        $case->update([
            'file_no' => $data['file_no'],
            'title' => $data['title'],
            'client_mobile' => $data['client_mobile'],
            'client_name' => $client?->name ?? $case->client_name,
            'case_date' => $data['case_date'],
            'court_name' => $data['court_name'],
            'case_no' => $data['case_no'],
            'case_type' => $data['case_type'],
            'stage' => $data['stage'],
            'police_station' => $data['police_station'] ?? '',
            'sections' => $data['sections'] ?? '',
            'act' => $data['act'] ?? '',
            'description' => $data['description'] ?? '',
            'case_status' => $data['case_status'],
        ]);

        return redirect()->route('admin.cases.index')->with('success', 'Case updated successfully.');
    }

    public function destroy(CaseDetail $case): RedirectResponse
    {
        $case->delete();

        return back()->with('success', 'Case deleted successfully.');
    }
}
