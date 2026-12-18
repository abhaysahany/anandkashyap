@extends('layouts.client')
@section('title', 'Make Payment')
@section('content')
<div class="row"><div class="col-12"><div class="page-title-box"><h4 class="page-title">Make Payment</h4></div></div></div>
<div class="card"><div class="card-body">
    <div class="row mb-3">
        <div class="col-md-4"><h6>Total Fee: ₹{{ number_format($totalFee, 2) }}</h6></div>
        <div class="col-md-4"><h6 class="text-success">Received Fee: ₹{{ number_format($totalReceived, 2) }}</h6></div>
        <div class="col-md-4"><h5 class="text-danger">Balance Fee: ₹{{ number_format($duePayment, 2) }}</h5></div>
    </div>

    <form method="POST" action="{{ route('client.payments.submit') }}">
        @csrf
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Amount *</label>
                <input type="number" step="0.01" min="1" name="amount_received" class="form-control" value="{{ $duePayment > 0 ? $duePayment : '' }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Payment Mode *</label>
                <select name="receiving_mode" class="form-select">
                    <option value="UPI">UPI</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Card">Card</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Comment</label>
                <input type="text" name="comment" class="form-control" placeholder="Reference / Remarks">
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Pay Now</button>
    </form>
</div></div>
@endsection
