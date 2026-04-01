<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class AppLogger
{
    public static function info(string $event, array $context = []): void
    {
        Log::info($event, self::buildContext($context));
    }

    public static function warning(string $event, array $context = []): void
    {
        Log::warning($event, self::buildContext($context));
    }

    public static function error(string $event, array $context = []): void
    {
        Log::error($event, self::buildContext($context));
    }

    private static function buildContext(array $context = []): array
    {
        return array_merge([
            'ip' => request()->ip(),
            'user_id' => auth()->id(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
        ], $context);
    }
}