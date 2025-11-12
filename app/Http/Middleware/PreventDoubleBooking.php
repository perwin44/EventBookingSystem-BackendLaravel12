<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventDoubleBooking
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->user()->id ?? null;
        $ticketId =  ($request->route('ticket')->id ?? $request->input('ticket_id'));
        if ($userId && $ticketId) {
            $exists = Booking::query()
                ->where('user_id', $userId)
                ->where('ticket_id', $ticketId)
                ->whereIn('status', ['pending','confirmed'])
                ->exists();
            if ($exists) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Duplicate booking detected for this ticket.'
                ], 422);
            }
        }
        return $next($request);
    }
}
