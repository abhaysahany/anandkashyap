<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\PaymentDetail;
use App\Services\PaymentCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function summary(Request $request, PaymentCalculatorService $calculator): View
    {
        $client = auth('client')->user();
        $perPage = $this->resolvePerPage($request);
        $entries = $client->payments()->latest('date')->latest('id')->paginate($perPage)->withQueryString();

        $totalFee = $calculator->totalFee($client->mobile);
        $totalReceived = $calculator->totalReceived($client->mobile);
        $duePayment = $totalFee - $totalReceived;

        return view('client.payments.summary', compact('entries', 'totalFee', 'totalReceived', 'duePayment', 'perPage'));
    }

    public function makePayment(PaymentCalculatorService $calculator): View
    {
        $client = auth('client')->user();
        $totalFee = $calculator->totalFee($client->mobile);
        $totalReceived = $calculator->totalReceived($client->mobile);
        $duePayment = $totalFee - $totalReceived;

        return view('client.payments.make', compact('client', 'totalFee', 'totalReceived', 'duePayment'));
    }

    public function submitPayment(Request $request, PaymentCalculatorService $calculator): RedirectResponse
    {
        $client = auth('client')->user();
        $data = $request->validate([
            'amount_received' => ['required', 'numeric', 'min:1'],
            'receiving_mode' => ['required', 'string', 'max:50'],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        $receiptNo = $calculator->nextReceiptNo();

        PaymentDetail::create([
            'receipt_no' => $receiptNo,
            'date' => now()->toDateString(),
            'client_mobile' => $client->mobile,
            'client_name' => $client->name,
            'case_title' => '',
            'comment' => $data['comment'] ?? 'Online client payment',
            'amount_fee' => 0,
            'amount_received' => $data['amount_received'],
            'receiving_mode' => $data['receiving_mode'],
            'paid_by' => $client->name,
            'entry_type' => 'Payment',
        ]);

        return redirect()->route('client.payments.summary')
            ->with('success', "Payment recorded successfully! Receipt #{$receiptNo}");
    }
}
