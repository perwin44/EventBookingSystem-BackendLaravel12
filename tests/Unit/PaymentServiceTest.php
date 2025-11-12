<?php

namespace Tests\Unit;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    /**
     * A basic feature test example.
     */
   use RefreshDatabase;

    public function test_charge_success_when_even_cents(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $ticket = Ticket::factory()->create(['price' => 25.00]);
        $booking = Booking::factory()->create(['user_id'=>$user->id,'ticket_id'=>$ticket->id,'quantity'=>2,'status'=>'pending']);

        $svc = new PaymentService();
        $res = $svc->charge($booking, 50.00);
        $this->assertSame('success', $res['status']);
        $this->assertDatabaseHas('payments', ['booking_id' => $booking->id, 'status' => 'success']);
    }
}
