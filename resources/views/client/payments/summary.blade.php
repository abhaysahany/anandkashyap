@extends('layouts.client')
@section('title', 'Payment Summary')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Payment Summary</h4></div></div></div>
<div class="card"><div class="card-body">
    <div class="mb-3">
        <strong>Total Fee:</strong> ₹{{ number_format($totalFee, 2) }} |
        <strong class="text-success">Paid:</strong> ₹{{ number_format($totalReceived, 2) }} |
        <strong class="text-danger">Balance:</strong> ₹{{ number_format($duePayment, 2) }}
    </div>
    <table class="table table-bordered table-sm">
        <thead><tr><th>Date</th><th>Receipt #</th><th>Type</th><th>Comment</th><th>Task Fee</th><th>Paid Fee</th></tr></thead>
        <tbody>
            @forelse($entries as $entry)
                <tr>
                    <td>{{ optional($entry->date)->format('d-M-Y') }}</td>
                    <td>{{ $entry->receipt_no ?: '-' }}</td>
                    <td>{{ $entry->entry_type }}</td>
                    <td>{{ $entry->comment }}</td>
                    <td>{{ $entry->amount_fee > 0 ? '₹'.number_format($entry->amount_fee, 2) : '-' }}</td>
                    <td>{{ $entry->amount_received > 0 ? '₹'.number_format($entry->amount_received, 2) : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">No payment records found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection
