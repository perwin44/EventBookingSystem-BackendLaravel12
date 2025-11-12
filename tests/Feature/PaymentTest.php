<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_mock_payment_flow(): void
    {
        $org = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $org->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id, 'price' => 50, 'quantity' => 10]);

        $cust = User::factory()->create(['role' => 'customer']);
        $token = $cust->createToken('api')->plainTextToken;

        $booking = $this->withToken($token)->postJson("/api/tickets/{$ticket->id}/bookings", ['quantity' => 1])
            ->assertCreated()->json('data');

        // Amount 50.00 -> success (even cents)
        $this->withToken($token)->postJson("/api/bookings/{$booking['id']}/payment", ['amount' => 50.00])
            ->assertOk()->assertJsonPath('data.status', 'success');
    }
}
