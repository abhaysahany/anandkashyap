<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStage;
use App\Models\CaseType;
use App\Models\CourtName;
use App\Models\PoliceStation;
use App\Models\TaskType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    public function caseTypes(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $items = CaseType::orderBy('case_type')->paginate($perPage)->withQueryString();

        return view('admin.masters.case-types', compact('items', 'perPage'));
    }

    public function storeCaseType(Request $request): RedirectResponse
    {
        $data = $request->validate(['case_type' => ['required', 'string', 'max:100', 'unique:case_type,case_type']]);
        CaseType::create($data);

        return back()->with('success', 'Case type added.');
    }

    public function destroyCaseType(CaseType $caseType): RedirectResponse
    {
        $caseType->delete();

        return back()->with('success', 'Case type deleted.');
    }

    public function caseStages(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $caseTypes = CaseType::orderBy('case_type')->get();
        $items = CaseStage::orderBy('case_type')->orderBy('case_stage')->paginate($perPage)->withQueryString();

        return view('admin.masters.case-stages', compact('items', 'caseTypes', 'perPage'));
    }

    public function storeCaseStage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'case_type' => ['required', 'string', 'max:255'],
            'case_stage' => ['required', 'string', 'max:255'],
        ]);
        CaseStage::firstOrCreate($data);

        return back()->with('success', 'Case stage added.');
    }

    public function destroyCaseStage(CaseStage $caseStage): RedirectResponse
    {
        $caseStage->delete();

        return back()->with('success', 'Case stage deleted.');
    }

    public function courts(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $items = CourtName::orderBy('court_name')->paginate($perPage)->withQueryString();

        return view('admin.masters.courts', compact('items', 'perPage'));
    }

    public function storeCourt(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'court_name' => ['required', 'string', 'max:255'],
            'initial' => ['required', 'string', 'max:10'],
        ]);
        CourtName::create($data);

        return back()->with('success', 'Court added.');
    }

    public function destroyCourt(CourtName $court): RedirectResponse
    {
        $court->delete();

        return back()->with('success', 'Court deleted.');
    }

    public function taskTypes(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $items = TaskType::orderBy('task_type')->paginate($perPage)->withQueryString();

        return view('admin.masters.task-types', compact('items', 'perPage'));
    }

    public function storeTaskType(Request $request): RedirectResponse
    {
        $data = $request->validate(['task_type' => ['required', 'string', 'max:100', 'unique:task_type,task_type']]);
        TaskType::create($data);

        return back()->with('success', 'Task type added.');
    }

    public function destroyTaskType(TaskType $taskType): RedirectResponse
    {
        $taskType->delete();

        return back()->with('success', 'Task type deleted.');
    }

    public function policeStations(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $items = PoliceStation::orderBy('station_name')->paginate($perPage)->withQueryString();

        return view('admin.masters.police-stations', compact('items', 'perPage'));
    }

    public function storePoliceStation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'station_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
        ]);
        PoliceStation::create($data);

        return back()->with('success', 'Police station added.');
    }

    public function destroyPoliceStation(PoliceStation $policeStation): RedirectResponse
    {
        $policeStation->delete();

        return back()->with('success', 'Police station deleted.');
    }
}
