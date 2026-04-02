<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Band;

class BandTest extends TestCase
{
     use RefreshDatabase;
    
     public function test_can_create_band(): void
{
    $response = $this->postJson('/api/v1/bands', [
        'name' => 'Linkin Park',
        'gender' => 'Rock',
    ]);

    $response->assertStatus(201)
             ->assertJsonFragment([
                 'name' => 'Linkin Park'
             ]);

    $this->assertDatabaseHas('bands', [
        'name' => 'Linkin Park'
    ]);
}

public function test_create_band_fails_without_name(): void
{
    $response = $this->postJson('/api/v1/bands', []);

    $response->assertStatus(422)
             ->assertJsonValidationErrors(['name']);
}

public function test_can_list_bands(): void
{
    Band::factory()->count(3)->create();

    $response = $this->getJson('/api/v1/bands');

    $response->assertStatus(200)
             ->assertJsonStructure(['data']);
}

public function test_can_show_band(): void
{
    $band = Band::factory()->create();

    $response = $this->getJson("/api/v1/bands/{$band->id}");

    $response->assertStatus(200)
             ->assertJsonFragment([
                 'id' => $band->id
             ]);
}

public function test_returns_404_when_band_not_found(): void
{
    $response = $this->getJson('/api/v1/bands/999');

    $response->assertStatus(404);
}
}
