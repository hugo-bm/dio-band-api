<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Support\AppLogger;
use Tests\TestCase;

class HandlerTest extends TestCase
{
    use RefreshDatabase;

    /**
     *  Teste: ModelNotFound (404)
     */
    public function test_returns_404_for_missing_model(): void
    {
        $response = $this->getJson('/api/v1/bands/999');

        $response->assertStatus(404)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Resource not found'
                 ]);
    }

    /**
     *  Teste: ValidationException (422)
     */
    public function test_returns_422_for_validation_error(): void
    {
        $response = $this->postJson('/api/v1/bands', []);

        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Validation failed'
                 ])
                 ->assertJsonStructure(['errors']);
    }

    /**
     *  Teste: HttpException (403)
     */
    public function test_returns_http_exception(): void
    {
        $response = $this->getJson('/api/v1/forbidden-test');

        $response->assertStatus(403)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Forbidden test'
                 ]);
    }

    /**
     *  Teste: Erro genérico (500)
     */
    public function test_returns_500_for_generic_error(): void
    {
        $response = $this->getJson('/api/v1/error-test');

        $response->assertStatus(500)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Internal server error'
                 ]);
    }

    /**
     *  Teste: Logging de erro (register)
     */
    // public function test_logs_error_when_exception_occurs(): void
    // {
    //     AppLogger::shouldReceive('error')
    //         ->once()
    //         ->withArgs(function ($message, $context) {
    //             return $message === 'system.error'
    //                 && isset($context['message']);
    //         });

    //     $this->getJson('/api/v1/error-test');
    // }
}
