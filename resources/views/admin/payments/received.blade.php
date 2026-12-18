@extends('layouts.admin')

@section('title', 'Received Payments')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Payment Management</h4>
            <div class="page-title-right d-flex gap-2">
                <a href="{{ route('admin.payments.receive') }}" class="btn btn-primary btn-sm">
                    <i class="uil-plus me-1"></i> Receive Payment
                </a>
                <a href="{{ route('admin.payments.pending') }}" class="btn btn-secondary btn-sm">
                    <i class="uil-receipt me-1"></i> Payment Details
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h4 class="header-title mb-0">Received Payment Details</h4>
            <x-admin.per-page :per-page="$perPage" />
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Receipt #</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Case Title</th>
                        <th>Mode</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td>{{ $payments->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">#{{ $p->receipt_no }}</td>
                            <td class="text-nowrap">{{ optional($p->date)->format('d-M-Y') ?? '-' }}</td>
                            <td>{{ $p->client_name }} <small class="text-muted">({{ $p->client_mobile }})</small></td>
                            <td>{{ $p->case_title ?: '-' }}</td>
                            <td><span class="badge bg-info text-dark">{{ $p->receiving_mode ?: '-' }}</span></td>
                            <td class="fw-semibold text-success">₹{{ number_format($p->amount_received, 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.payments.destroy', $p) }}" onsubmit="return confirm('Delete this payment record?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No payments received yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination-footer :paginator="$payments" />
    </div>
</div>
@endsection
