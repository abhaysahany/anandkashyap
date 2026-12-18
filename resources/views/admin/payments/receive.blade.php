@extends('layouts.admin')

@section('title', 'Receive Payment')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Payment Management</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.payments.received') }}" class="btn btn-secondary btn-sm">
                    <i class="uil-receipt me-1"></i> Received Payment Details
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-4" style="border-bottom: 1px solid var(--aka-border);">
            <div>
                <h4 class="header-title mb-1">Receive Payment</h4>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Record a client fee receipt. Next Receipt Number: <strong>#{{ $nextReceiptNo }}</strong></p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.payments.store-payment') }}" autocomplete="off">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="client_mobile">Client Details : *</label>
                    <select id="client_mobile" name="client_mobile" class="form-select" required>
                        <option value="" {{ old('client_mobile') ? '' : 'selected' }} disabled>Select Client</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->mobile }}" {{ old('client_mobile') === $c->mobile ? 'selected' : '' }}>
                                {{ $c->name }} - {{ $c->mobile }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="case_title">Case Title :</label>
                    <select id="case_title" name="case_title" class="form-select">
                        <option value="" {{ old('case_title') ? '' : 'selected' }}>Select Case Title</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="date">Payment Date : *</label>
                    <input type="date" id="date" name="date" class="form-control" value="{{ old('date') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="receiving_mode">Payment Mode : *</label>
                    <select id="receiving_mode" name="receiving_mode" class="form-select" required>
                        <option value="" {{ old('receiving_mode') ? '' : 'selected' }} disabled>Select Payment Mode</option>
                        @foreach(['Cash', 'UPI', 'Bank Transfer', 'Cheque', 'NEFT / RTGS'] as $mode)
                            <option value="{{ $mode }}" {{ old('receiving_mode') === $mode ? 'selected' : '' }}>{{ $mode }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="comment">Comment :</label>
                    <input type="text" id="comment" name="comment" class="form-control" placeholder="Enter Payment Comment" value="{{ old('comment') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="paid_by">Paid By :</label>
                    <input type="text" id="paid_by" name="paid_by" class="form-control" placeholder="Who Paid the Amount" value="{{ old('paid_by') }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="amount_received">Received Amount : *</label>
                    <input type="number" step="0.01" min="1" id="amount_received" name="amount_received" class="form-control" placeholder="Enter Received Amount" value="{{ old('amount_received') }}" required>
                </div>
            </div>

            <div class="d-flex justify-content-end pt-2">
                <button class="btn btn-primary" type="submit">
                    <i class="uil-check-circle me-1"></i> Receive Payment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const clientSelect = document.getElementById('client_mobile');
    const caseSelect = document.getElementById('case_title');
    const oldCaseTitle = @json(old('case_title', ''));

    function loadClientCases(mobile) {
        caseSelect.innerHTML = '<option value="">Select Case Title</option>';
        if (!mobile) return;

        fetch('{{ route('admin.payments.client-cases') }}?client_mobile=' + encodeURIComponent(mobile), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then((res) => res.json())
        .then((cases) => {
            cases.forEach((c) => {
                if (!c.title) return;
                const opt = document.createElement('option');
                opt.value = c.title;
                opt.textContent = (c.file_no ? '[' + c.file_no + '] ' : '') + c.title;
                if (oldCaseTitle && oldCaseTitle === c.title) {
                    opt.selected = true;
                }
                caseSelect.appendChild(opt);
            });
        })
        .catch(() => {});
    }

    clientSelect?.addEventListener('change', function () {
        loadClientCases(this.value);
    });

    if (clientSelect && clientSelect.value) {
        loadClientCases(clientSelect.value);
    }
})();
</script>
@endpush
