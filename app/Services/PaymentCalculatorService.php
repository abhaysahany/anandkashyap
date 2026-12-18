<?php

namespace App\Services;

use App\Models\PaymentDetail;
use Illuminate\Support\Facades\DB;

class PaymentCalculatorService
{
    /**
     * Calculate total fee billed for a client by mobile number.
     */
    public function totalFee(string $clientMobile): float
    {
        return (float) PaymentDetail::where('client_mobile', $clientMobile)
            ->where('entry_type', 'Fee')
            ->sum('amount_fee');
    }

    /**
     * Calculate total payment received from a client by mobile number.
     */
    public function totalReceived(string $clientMobile): float
    {
        return (float) PaymentDetail::where('client_mobile', $clientMobile)
            ->where('entry_type', 'Payment')
            ->sum('amount_received');
    }

    /**
     * Calculate remaining due payment for a client.
     */
    public function duePayment(string $clientMobile): float
    {
        return $this->totalFee($clientMobile) - $this->totalReceived($clientMobile);
    }

    /**
     * Generate the next receipt number safely inside a transaction.
     */
    public function nextReceiptNo(): int
    {
        return DB::transaction(function () {
            $max = PaymentDetail::lockForUpdate()->max('receipt_no');
            return $max ? ((int) $max + 1) : 1;
        });
    }
}
