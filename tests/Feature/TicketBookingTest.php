<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TicketBookingTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_customer_books_ticket_and_prevent_double(): void
    {
        $org = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $org->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'quantity' => 10]);

        $cust = User::factory()->create(['role' => 'customer']);
        $token = $cust->createToken('api')->plainTextToken;

        $this->withToken($token)->postJson("/api/tickets/{$ticket->id}/bookings", ['quantity' => 2])->assertCreated();
        $this->withToken($token)->postJson("/api/tickets/{$ticket->id}/bookings", ['quantity' => 1])->assertStatus(422);
    }
}
