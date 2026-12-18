@extends('layouts.client')
@section('title', 'Payment Summary')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Payment Summary</h4></div></div></div>
<div class="card"><div class="card-body">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <h4 class="header-title mb-0">Payment Ledger</h4>
            <x-admin.per-page :per-page="$perPage" />
        </div>
        <div class="small">
            <strong>Total Fee:</strong> ₹{{ number_format($totalFee, 2) }} |
            <strong class="text-success">Paid:</strong> ₹{{ number_format($totalReceived, 2) }} |
            <strong class="text-danger">Balance:</strong> ₹{{ number_format($duePayment, 2) }}
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
            <thead><tr><th>S.No</th><th>Date</th><th>Receipt #</th><th>Type</th><th>Comment</th><th>Task Fee</th><th>Paid Fee</th></tr></thead>
            <tbody>
                @forelse($entries as $entry)
                    <tr>
                        <td>{{ $entries->firstItem() + $loop->index }}</td>
                        <td class="text-nowrap">{{ optional($entry->date)->format('d-M-Y') }}</td>
                        <td>{{ $entry->receipt_no ?: '-' }}</td>
                        <td><span class="badge {{ $entry->entry_type === 'Payment' ? 'bg-success' : 'bg-info text-dark' }}">{{ $entry->entry_type }}</span></td>
                        <td>{{ $entry->comment }}</td>
                        <td>{{ $entry->amount_fee > 0 ? '₹'.number_format($entry->amount_fee, 2) : '-' }}</td>
                        <td>{{ $entry->amount_received > 0 ? '₹'.number_format($entry->amount_received, 2) : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No payment records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-admin.pagination-footer :paginator="$entries" />
</div></div>
@endsection
