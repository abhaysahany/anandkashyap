@extends('layouts.admin')

@section('title', 'Payment Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Payment Management</h4>
            <div class="page-title-right d-flex gap-2">
                <a href="{{ route('admin.payments.create-fee') }}" class="btn btn-primary btn-sm">
                    <i class="uil-plus me-1"></i> Add New Fee
                </a>
                <a href="{{ route('admin.payments.receive') }}" class="btn btn-gold btn-sm">
                    <i class="uil-rupee-sign me-1"></i> Receive Payment
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <h4 class="header-title mb-0">Payment Details</h4>
                <x-admin.per-page :per-page="$perPage" />
            </div>
            <form method="GET" class="d-flex align-items-center gap-2" style="min-width: min(100%, 360px);">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search client name or mobile...">
                <button class="btn btn-secondary text-nowrap" type="submit">Search</button>
                @if($search !== '')
                    <a href="{{ route('admin.payments.pending', (int) $perPage !== 10 ? ['per_page' => $perPage] : []) }}" class="btn btn-secondary text-nowrap">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Image</th>
                        <th>Client Name</th>
                        <th>File No</th>
                        <th>Case Title</th>
                        <th>Total Fee</th>
                        <th>Received Fee</th>
                        <th>Due Fee</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        @php
                            $imageFile = trim((string) $client->image);
                            $imagePath = ($imageFile !== '' && file_exists(public_path('assets/client_images/' . $imageFile)))
                                ? asset('assets/client_images/' . $imageFile)
                                : asset('assets/client_images/default-user.png');
                        @endphp
                        <tr>
                            <td>{{ $clients->firstItem() + $loop->index }}</td>
                            <td class="text-center">
                                <img
                                    src="{{ $imagePath }}"
                                    alt="{{ $client->name }}"
                                    width="44"
                                    height="44"
                                    style="object-fit: cover; border-radius: 6px; border: 1px solid rgba(197, 161, 108, 0.45);"
                                    loading="lazy"
                                >
                            </td>
                            <td class="fw-semibold">{{ $client->name }}</td>
                            <td>{{ $client->latest_file_no }}</td>
                            <td>{{ $client->latest_case_title }}</td>
                            <td>{{ number_format($client->total_fee, 2) }}</td>
                            <td>{{ number_format($client->received_fee, 2) }}</td>
                            <td class="{{ $client->due_fee > 0 ? 'text-danger fw-bold' : '' }}">
                                {{ number_format($client->due_fee, 2) }}
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="btn btn-primary btn-sm aka-payment-detail-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#akaPaymentLedgerModal"
                                    data-client-name="{{ $client->name }}"
                                    data-client-mobile="{{ $client->mobile }}"
                                    data-total-fee="{{ number_format($client->total_fee, 2) }}"
                                    data-received-fee="{{ number_format($client->received_fee, 2) }}"
                                    data-due-fee="{{ number_format($client->due_fee, 2) }}"
                                    data-entries='@json($client->ledger_entries)'
                                >
                                    Detailed
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No client payment records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-admin.pagination-footer :paginator="$clients" />
    </div>
</div>

<!-- Client Payment Ledger Modal -->
<div class="modal fade" id="akaPaymentLedgerModal" tabindex="-1" aria-labelledby="akaPaymentLedgerTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--aka-navy); color: #fff;">
                <div>
                    <h5 class="modal-title mb-0" id="akaPaymentLedgerTitle" style="color: #fff;">Client Payment Ledger</h5>
                    <small id="aka-ledger-sub" style="color: var(--aka-gold);"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3 text-center">
                    <div class="col-md-4">
                        <div class="p-2 rounded" style="background: var(--aka-ivory);">
                            <small class="text-muted d-block">Total Fee</small>
                            <strong id="aka-ledger-fee">0.00</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 rounded" style="background: var(--aka-ivory);">
                            <small class="text-muted d-block">Received Fee</small>
                            <strong class="text-success" id="aka-ledger-received">0.00</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-2 rounded" style="background: var(--aka-ivory);">
                            <small class="text-muted d-block">Due Fee</small>
                            <strong class="text-danger" id="aka-ledger-due">0.00</strong>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Case Title</th>
                                <th>Mode</th>
                                <th>Fee</th>
                                <th>Received</th>
                                <th>Comment</th>
                            </tr>
                        </thead>
                        <tbody id="aka-ledger-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const tbody = document.getElementById('aka-ledger-body');
    document.querySelectorAll('.aka-payment-detail-btn').forEach((btn) => {
        btn.addEventListener('click', function () {
            document.getElementById('akaPaymentLedgerTitle').textContent = this.dataset.clientName || 'Client Payment Ledger';
            document.getElementById('aka-ledger-sub').textContent = 'Mobile: ' + (this.dataset.clientMobile || '');
            document.getElementById('aka-ledger-fee').textContent = '₹' + this.dataset.totalFee;
            document.getElementById('aka-ledger-received').textContent = '₹' + this.dataset.receivedFee;
            document.getElementById('aka-ledger-due').textContent = '₹' + this.dataset.dueFee;

            const entries = JSON.parse(this.dataset.entries || '[]');
            tbody.innerHTML = '';

            if (entries.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-3">No fee or payment transactions recorded for this client yet.</td></tr>';
                return;
            }

            entries.forEach((item) => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="text-nowrap">${item.date}</td>
                    <td><span class="badge ${item.entry_type === 'Payment' ? 'bg-success' : 'bg-info text-dark'}">${item.entry_type}</span></td>
                    <td>${item.case_title}</td>
                    <td>${item.mode}</td>
                    <td>${item.fee}</td>
                    <td>${item.received}</td>
                    <td>${item.comment}</td>
                `;
                tbody.appendChild(tr);
            });
        });
    });
})();
</script>
@endpush
