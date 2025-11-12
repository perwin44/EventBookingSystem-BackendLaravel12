<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TicketControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_organizer_can_create_update_delete_ticket(): void
    {
        $org = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $org->id]);
        $token = $org->createToken('api')->plainTextToken;

        // Create Ticket
        $ticket = $this->withToken($token)->postJson("/api/events/{$event->id}/tickets", [
            'type' => 'VIP', 'price' => 80, 'quantity' => 30
        ])->assertCreated()->json('data');

        // Update Ticket
        $this->withToken($token)->putJson("/api/tickets/{$ticket['id']}", ['quantity' => 20])
            ->assertOk()->assertJsonPath('data.quantity', 20);

        // Delete Ticket
        $this->withToken($token)->deleteJson("/api/tickets/{$ticket['id']}")
            ->assertOk()->assertJson(['status' => 'success']);
    }

    public function test_forbidden_if_not_event_owner(): void
    {
        $org1 = User::factory()->create(['role' => 'organizer']);
        $org2 = User::factory()->create(['role' => 'organizer']);
        $event = Event::factory()->create(['created_by' => $org1->id]);
        $token = $org2->createToken('api')->plainTextToken;

        $this->withToken($token)->postJson("/api/events/{$event->id}/tickets", [
            'type' => 'Standard','price' => 60,'quantity' => 10
        ])->assertStatus(403);
    }
}
