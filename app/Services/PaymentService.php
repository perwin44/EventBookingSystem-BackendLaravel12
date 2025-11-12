<?php
namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;

class PaymentService
{
    /**
     * Simulate a payment charge.
     * Return array: [status => 'success'|'failed', 'amount' => float]
     */
    public function charge(Booking $booking, float $amount): array
    {
        // Deterministic mock: success if amount % 2 == 0 (cents), else failed
        $cents = (int) round($amount * 100);
        $success = ($cents % 2) === 0;
        $status = $success ? 'success' : 'failed';

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $amount,
            'status' => $status,
        ]);

        if ($success) {
            $booking->update(['status' => 'confirmed']);
        }

        return ['status' => $status, 'amount' => $amount];
    }
}