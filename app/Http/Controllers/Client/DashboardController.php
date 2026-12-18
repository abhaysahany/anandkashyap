<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\PaymentCalculatorService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, PaymentCalculatorService $calculator): View
    {
        $client = auth('client')->user();
        $casesPerPage = $this->resolvePerPage($request, 'cases_per_page');
        $datesPerPage = $this->resolvePerPage($request, 'dates_per_page');

        $cases = $client->cases()
            ->latest('id')
            ->paginate($casesPerPage, ['*'], 'cases_page')
            ->withQueryString();

        $upcomingDates = $client->tasks()
            ->whereDate('due_date', '>=', now()->toDateString())
            ->orderBy('due_date')
            ->paginate($datesPerPage, ['*'], 'dates_page')
            ->withQueryString();

        $totalFee = $calculator->totalFee($client->mobile);
        $totalReceived = $calculator->totalReceived($client->mobile);
        $duePayment = $totalFee - $totalReceived;

        return view('client.dashboard', compact(
            'client',
            'cases',
            'upcomingDates',
            'totalFee',
            'totalReceived',
            'duePayment',
            'casesPerPage',
            'datesPerPage'
        ));
    }
}
