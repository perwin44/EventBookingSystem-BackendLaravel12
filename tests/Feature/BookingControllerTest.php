<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BookingControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_customer_can_cancel_booking(): void
    {
        $cust = User::factory()->create(['role' => 'customer']);
        $event = Event::factory()->create(['created_by' => User::factory()->create(['role' => 'organizer'])->id]);
        $ticket = Ticket::factory()->create(['event_id' => $event->id]);
        $booking = Booking::factory()->create(['user_id' => $cust->id,'ticket_id' => $ticket->id,'status' => 'pending']);
        $token = $cust->createToken('api')->plainTextToken;

        $this->withToken($token)->putJson("/api/bookings/{$booking->id}/cancel")
            ->assertOk()->assertJsonPath('data.status','cancelled');
    }
}
