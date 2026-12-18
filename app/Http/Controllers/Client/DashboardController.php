<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\PaymentCalculatorService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(PaymentCalculatorService $calculator): View
    {
        $client = auth('client')->user();
        $cases = $client->cases()->latest('id')->get();
        $upcomingDates = $client->tasks()
            ->whereDate('due_date', '>=', now()->toDateString())
            ->orderBy('due_date')
            ->limit(10)
            ->get();

        $totalFee = $calculator->totalFee($client->mobile);
        $totalReceived = $calculator->totalReceived($client->mobile);
        $duePayment = $totalFee - $totalReceived;

        return view('client.dashboard', compact('client', 'cases', 'upcomingDates', 'totalFee', 'totalReceived', 'duePayment'));
    }
}
