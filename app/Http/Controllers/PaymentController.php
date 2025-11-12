<?php

namespace App\Http\Controllers;

use App\Mail\SendMail;
use App\Models\Booking;
use App\Models\Payment;
use App\Notifications\BookingConfirmedNotification;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function pay(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['status'=>'error','message'=>'Forbidden'], 403);
        }
        $amount = (float) ($request->input('amount') ?? ($booking->quantity * $booking->ticket->price));
        $result = $this->payments->charge($booking, $amount);

        if ($result['status'] === 'success') {
            $user = $request->user();
            $eventTitle = $booking->ticket->event->title;
            $user->notify(new BookingConfirmedNotification($eventTitle, $booking->quantity));
        }

        return response()->json(['status'=>'success','data'=>$result]);
    }

    public function show(Payment $payment): JsonResponse
    {
        return response()->json(['status'=>'success','data'=>$payment->load('booking.ticket.event')]);
    }
}
