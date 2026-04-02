<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Band;
use App\Models\Song;
use Database\Factories\BandFactory;

class SongTest extends TestCase
{

    use RefreshDatabase;
    
    public function test_can_create_song(): void
{
    $band = Band::factory()->create([
        'name' => 'Linkin Park'
    ]);

    $response = $this->postJson('/api/v1/songs', [
        'title' => 'Numb',
        'gender' => 'Rock',
        'track_number' => 1,
        'release_date' => '2003-03-25',
        'duration' => 185000,
        'band_name' => $band->name,
    ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('songs', [
        'title' => 'Numb'
    ]);
}

public function test_create_song_fails_with_invalid_band(): void
{
    $response = $this->postJson('/api/v1/songs', [
        'title' => 'Numb',
        'gender' => 'Rock',
        'track_number' => 1,
        'release_date' => '2003-03-25',
        'duration' => 185000,
        'band_name' => 'Fake Band',
    ]);

    $response->assertStatus(422)
             ->assertJsonValidationErrors(['band_name']);
}

public function test_songs_are_paginated(): void
{
    $band = Band::factory()->create();

    Song::factory()->count(15)->create([
        'band_id' => $band->id
    ]);

    $response = $this->getJson('/api/v1/songs?per_page=10');

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'data',
                 'links'
             ]);
}

}
