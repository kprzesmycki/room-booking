<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoomUnavailableException extends Exception
{
    public function __construct(
        string $message = "Wybrany termin dla tej sali jest już zajęty.",
        int $code = 422,
        ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Automatycznie renderuje wyjątek jako odpowiedź HTTP (JSON dla API).
     */
    public function render(Request $request): JsonResponse|false
    {
        if (! $request->expectsJson()) {
            return false;
        }

        return response()->json([
            'message' => $this->getMessage(),
            'errors' => [
                'starts_at' => [$this->getMessage()],
            ],
        ], $this->getCode() ?: 422);
    }
}
