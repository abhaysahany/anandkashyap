<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseDetail;
use App\Models\ClientDetail;
use App\Models\PaymentDetail;
use App\Services\PaymentCalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function clientCases(Request $request): JsonResponse
    {
        $mobile = trim((string) $request->query('client_mobile', ''));
        if ($mobile === '') {
            return response()->json([]);
        }

        $cases = CaseDetail::where('client_mobile', $mobile)
            ->orderByDesc('id')
            ->get(['title', 'file_no', 'case_no']);

        return response()->json($cases);
    }

    public function createFee(): View
    {
        $clients = ClientDetail::orderBy('name')->get(['id', 'name', 'mobile']);

        return view('admin.payments.create-fee', compact('clients'));
    }

    public function storeFee(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_mobile' => ['required', 'string', 'max:15'],
            'case_title' => ['nullable', 'string', 'max:100'],
            'amount_fee' => ['required', 'numeric', 'min:1'],
            'comment' => ['nullable', 'string', 'max:255'],
            'date' => ['required', 'date'],
        ]);

        $client = ClientDetail::where('mobile', $data['client_mobile'])->firstOrFail();

        PaymentDetail::create([
            'receipt_no' => 0,
            'date' => $data['date'],
            'client_mobile' => $client->mobile,
            'client_name' => $client->name,
            'case_title' => $data['case_title'] ?? '',
            'comment' => $data['comment'] ?? '',
            'amount_fee' => $data['amount_fee'],
            'amount_received' => 0,
            'receiving_mode' => '',
            'paid_by' => '',
            'entry_type' => 'Fee',
        ]);

        return redirect()->route('admin.payments.pending')->with('success', 'Fee entry added successfully.');
    }

    public function receiveForm(PaymentCalculatorService $calculator): View
    {
        $clients = ClientDetail::orderBy('name')->get(['id', 'name', 'mobile']);
        $nextReceiptNo = $calculator->nextReceiptNo();

        return view('admin.payments.receive', compact('clients', 'nextReceiptNo'));
    }

    public function storePayment(Request $request, PaymentCalculatorService $calculator): RedirectResponse
    {
        $data = $request->validate([
            'client_mobile' => ['required', 'string', 'max:15'],
            'case_title' => ['nullable', 'string', 'max:100'],
            'amount_received' => ['required', 'numeric', 'min:1'],
            'receiving_mode' => ['required', 'string', 'max:50'],
            'paid_by' => ['nullable', 'string', 'max:100'],
            'comment' => ['nullable', 'string', 'max:255'],
            'date' => ['required', 'date'],
        ]);

        $client = ClientDetail::where('mobile', $data['client_mobile'])->firstOrFail();
        $receiptNo = $calculator->nextReceiptNo();

        PaymentDetail::create([
            'receipt_no' => $receiptNo,
            'date' => $data['date'],
            'client_mobile' => $client->mobile,
            'client_name' => $client->name,
            'case_title' => $data['case_title'] ?? '',
            'comment' => $data['comment'] ?? '',
            'amount_fee' => 0,
            'amount_received' => $data['amount_received'],
            'receiving_mode' => $data['receiving_mode'],
            'paid_by' => $data['paid_by'] ?? $client->name,
            'entry_type' => 'Payment',
        ]);

        return redirect()->route('admin.payments.received')->with('success', "Payment received! Receipt #{$receiptNo}");
    }

    public function pending(Request $request, PaymentCalculatorService $calculator): View
    {
        $search = trim((string) $request->query('q', ''));
        $perPage = $this->resolvePerPage($request);

        $clients = ClientDetail::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        $mobiles = $clients->pluck('mobile')->filter()->values();

        $casesByMobile = CaseDetail::whereIn('client_mobile', $mobiles)
            ->orderByDesc('id')
            ->get(['client_mobile', 'file_no', 'title'])
            ->groupBy('client_mobile');

        $entriesByMobile = PaymentDetail::whereIn('client_mobile', $mobiles)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get()
            ->groupBy('client_mobile');

        $clients->getCollection()->transform(function ($client) use ($calculator, $casesByMobile, $entriesByMobile) {
            $latestCase = $casesByMobile->get($client->mobile)?->first();
            $fee = $calculator->totalFee($client->mobile);
            $received = $calculator->totalReceived($client->mobile);

            $client->latest_file_no = $latestCase?->file_no ?: 'No File No';
            $client->latest_case_title = $latestCase?->title ?: 'No Title Yet';
            $client->total_fee = $fee;
            $client->received_fee = $received;
            $client->due_fee = $fee - $received;
            $client->ledger_entries = $entriesByMobile->get($client->mobile, collect())->map(function ($e) {
                return [
                    'date' => $e->date ? $e->date->format('d-M-Y') : '-',
                    'entry_type' => $e->entry_type,
                    'case_title' => $e->case_title ?: '-',
                    'mode' => $e->receiving_mode ?: '-',
                    'fee' => number_format((float) $e->amount_fee, 2),
                    'received' => number_format((float) $e->amount_received, 2),
                    'comment' => $e->comment ?: '-',
                ];
            })->values();

            return $client;
        });

        return view('admin.payments.pending', compact('clients', 'search', 'perPage'));
    }

    public function received(Request $request): View
    {
        $perPage = $this->resolvePerPage($request);
        $payments = PaymentDetail::where('entry_type', 'Payment')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.payments.received', compact('payments', 'perPage'));
    }

    public function destroy(PaymentDetail $payment): RedirectResponse
    {
        $payment->delete();

        return back()->with('success', 'Payment record deleted.');
    }
}
