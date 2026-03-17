<?php

namespace Tests\Feature;

use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PositionTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        $user        = User::factory()->create();
        $this->token = $user->createToken('test')->plainTextToken;
    }

    private function auth(): array
    {
        return ['Authorization' => 'Bearer ' . $this->token];
    }

    public function test_can_list_positions(): void
    {
        Position::create(['name' => 'Engineer', 'description' => 'Dev']);

        $response = $this->withHeaders($this->auth())
                         ->getJson('/api/v1/positions');

        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Engineer']);
    }

    public function test_can_create_position(): void
    {
        $response = $this->withHeaders($this->auth())
                         ->postJson('/api/v1/positions', [
                             'name'        => 'Designer',
                             'description' => 'UI Designer',
                         ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['name' => 'Designer']);

        $this->assertDatabaseHas('positions', ['name' => 'Designer']);
    }

    public function test_cannot_create_duplicate_position(): void
    {
        Position::create(['name' => 'Engineer', 'description' => 'Dev']);

        $response = $this->withHeaders($this->auth())
                         ->postJson('/api/v1/positions', [
                             'name' => 'Engineer',
                         ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name']);
    }

    public function test_can_update_position(): void
    {
        $position = Position::create(['name' => 'Engineer', 'description' => 'Dev']);

        $response = $this->withHeaders($this->auth())
                         ->putJson('/api/v1/positions/' . $position->id, [
                             'name' => 'Senior Engineer',
                         ]);

        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Senior Engineer']);
    }

    public function test_can_delete_position(): void
    {
        $position = Position::create(['name' => 'Temp', 'description' => 'Temp']);

        $response = $this->withHeaders($this->auth())
                         ->deleteJson('/api/v1/positions/' . $position->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('positions', ['id' => $position->id]);
    }
}