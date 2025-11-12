<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AuthTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_register_login_logout(): void
    {
        // Register
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'role' => 'customer'
        ])->assertCreated();

        $token = $registerResponse->json('data.token');
        $this->assertNotEmpty($token);

        // Login
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ])->assertOk();

        $loginToken = $loginResponse->json('data.token');
        $this->assertNotEmpty($loginToken);

        // Me endpoint
        $this->withToken($loginToken)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonStructure(['status', 'data' => ['id', 'name', 'email']]);

        // Logout
        $this->withToken($loginToken)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJson(['status' => 'success']);
    }
    // public function test_example(): void
    // {
    //     $response = $this->get('/');

    //     $response->assertStatus(200);
    // }
}
