<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EventCreationTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_organizer_can_crud_events(): void
    {
        $org = User::factory()->create(['role' => 'organizer']);
        $token = $org->createToken('api')->plainTextToken;

        $created = $this->withToken($token)->postJson('/api/events', [
            'title' => 'My Show', 'date' => now()->addDays(5), 'location' => 'Beirut'
        ])->assertCreated()->json('data');

        $this->withToken($token)->putJson('/api/events/'.$created['id'], ['location' => 'Tripoli'])->assertOk();
        $this->getJson('/api/events')->assertOk();
        $this->getJson('/api/events/'.$created['id'])->assertOk();
        $this->withToken($token)->deleteJson('/api/events/'.$created['id'])->assertOk();
    }
}
