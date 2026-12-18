<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CaseDetail;
use App\Models\TaskDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CaseController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $client = $request->user();
        $cases = $client->cases()->latest('id')->get();

        return response()->json([
            'code' => '1',
            'data' => $client,
            'case_data' => $cases->isEmpty() ? 'No Case Found' : $cases,
        ]);
    }

    public function cases(Request $request): JsonResponse
    {
        $cases = $request->user()->cases()->latest('id')->get();

        return response()->json([
            'code' => $cases->isEmpty() ? '2' : '1',
            'casedata' => $cases->isEmpty() ? 'No Case Found' : $cases,
        ]);
    }

    public function dates(Request $request): JsonResponse
    {
        $dates = $request->user()->tasks()
            ->whereDate('due_date', '>', now()->toDateString())
            ->where('task_type', 'Date')
            ->orderBy('due_date')
            ->get();

        return response()->json([
            'code' => $dates->isEmpty() ? '2' : '1',
            'dateData' => $dates->isEmpty() ? 'No data found' : $dates,
        ]);
    }

    public function progress(Request $request, string $caseNo): JsonResponse
    {
        $ownsCase = CaseDetail::where('case_no', $caseNo)
            ->where('client_mobile', $request->user()->mobile)
            ->exists();

        if (!$ownsCase) {
            return response()->json([
                'code' => '2',
                'caseProg' => 'Case not found or unauthorized',
            ], 403);
        }

        $tasks = TaskDetail::where('case_no', $caseNo)
            ->orderBy('due_date', 'asc')
            ->get();

        return response()->json([
            'code' => $tasks->isEmpty() ? '2' : '1',
            'caseProg' => $tasks->isEmpty() ? 'No Data Found' : $tasks,
        ]);
    }
}
