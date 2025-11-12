<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
     public function index(Request $request): JsonResponse
    {
        $bookings = Booking::with(['ticket.event','payment'])
            ->where('user_id', $request->user()->id)
            ->latest()->paginate(10);
        return response()->json(['status'=>'success','data'=>$bookings]);
    }

    public function store(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'quantity' => ['required','integer','min:1']
        ]);

        return DB::transaction(function () use ($request, $ticket, $data) {
            // Stock check
            $sold = $ticket->bookings()->whereIn('status', ['pending','confirmed'])->sum('quantity');
            $available = max(0, $ticket->quantity - $sold);
            if ($available < $data['quantity']) {
                return response()->json(['status'=>'error','message'=>'Not enough tickets available'], 422);
            }
            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'ticket_id' => $ticket->id,
                'quantity' => $data['quantity'],
                'status' => 'pending',
            ]);
            return response()->json(['status'=>'success','data'=>$booking], 201);
        });
    }

    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['status'=>'error','message'=>'Forbidden'], 403);
        }
        if ($booking->status === 'confirmed') {
            return response()->json(['status'=>'error','message'=>'Confirmed booking cannot be cancelled'], 422);
        }
        $booking->update(['status' => 'cancelled']);
        return response()->json(['status'=>'success','data'=>$booking]);
    }
}
