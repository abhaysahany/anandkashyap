<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CaseDetail;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CaseSummaryController extends Controller
{
    public function index(): View
    {
        $client = auth('client')->user();
        $cases = $client->cases()->latest('id')->get();

        return view('client.cases.index', compact('cases'));
    }

    public function show(CaseDetail $case): View
    {
        Gate::forUser(auth('client')->user())->authorize('view', $case);

        $tasks = $case->tasks()->orderBy('due_date', 'desc')->get();

        return view('client.cases.show', compact('case', 'tasks'));
    }
}
