<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CaseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CaseSummaryController extends Controller
{
    public function index(Request $request): View
    {
        $client = auth('client')->user();
        $perPage = $this->resolvePerPage($request);
        $cases = $client->cases()->latest('id')->paginate($perPage)->withQueryString();

        return view('client.cases.index', compact('cases', 'perPage'));
    }

    public function show(Request $request, CaseDetail $case): View
    {
        Gate::forUser(auth('client')->user())->authorize('view', $case);

        $perPage = $this->resolvePerPage($request);
        $tasks = $case->tasks()->orderBy('due_date', 'desc')->paginate($perPage)->withQueryString();

        return view('client.cases.show', compact('case', 'tasks', 'perPage'));
    }
}
