<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class TicketController extends Controller
{
    
    public function store(Request $request, Event $event): JsonResponse
{
    // Prevent other organizers from creating tickets for someone else's event
    if ($event->created_by !== auth()->id()) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    $validated = $request->validate([
        'type' => 'required|string',
        'price' => 'required|numeric|min:0',
        'quantity' => 'required|integer|min:1'
    ]);

    $ticket = $event->tickets()->create($validated);
    return response()->json(['status' => 'success', 'data' => $ticket], 201);
}

    public function update(Request $request, Ticket $ticket): JsonResponse
    {
        if ($request->user()->role !== 'organizer' && $ticket->event->created_by !== $request->user()->id) {
            return response()->json(['status'=>'error','message'=>'Forbidden'], 403);
        }
        $data = $request->validate([
            'type' => ['sometimes','string','max:100'],
            'price' => ['sometimes','numeric','min:0'],
            'quantity' => ['sometimes','integer','min:0'],
        ]);
        $ticket->update($data);
        return response()->json(['status'=>'success','data'=>$ticket]);
    }

    public function destroy(Request $request, Ticket $ticket): JsonResponse
    {
        if ($request->user()->role !== 'organizer' && $ticket->event->created_by !== $request->user()->id) {
            return response()->json(['status'=>'error','message'=>'Forbidden'], 403);
        }
        $ticket->delete();
        return response()->json(['status'=>'success','message'=>'Ticket deleted']);
    }
}
