<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentModelTest extends TestCase
{
    /**
     * A basic feature test example.
     */
     use RefreshDatabase;

    public function test_payment_relationship_and_status(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $ticket = Ticket::factory()->create();
        $booking = Booking::factory()->create(['user_id' => $user->id,'ticket_id' => $ticket->id]);
        $payment = Payment::factory()->create(['booking_id' => $booking->id,'amount' => 100]);

        $this->assertEquals($booking->id, $payment->booking->id);
        $this->assertDatabaseHas('payments', ['booking_id' => $booking->id]);
    }
}
