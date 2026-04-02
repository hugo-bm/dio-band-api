<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use App\Support\AppLogger;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (\Throwable $e) {
        AppLogger::error('system.error', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
            'ip' => request()->ip(),
            'url' => request()->fullUrl(),
        ]);
    });
    }

    public function render($request, \Throwable $e)
{
    // Model not found (404)
    if ($e instanceof ModelNotFoundException) {
        return response()->json([
            'success' => false,
            'message' => 'Resource not found'
        ], 404);
    }

    // Validation error (422)
    if ($e instanceof ValidationException) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->errors()
        ], 422);
    }

    // HTTP exceptions (403, 401, etc)
    if ($e instanceof HttpExceptionInterface) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage() ?: 'HTTP error'
        ], $e->getStatusCode());
    }

    // Generic error (500)
    return response()->json([
        'success' => false,
        'message' => 'Internal server error'
    ], 500);
}
}
