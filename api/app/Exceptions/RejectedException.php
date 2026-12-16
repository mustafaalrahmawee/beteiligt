<?php

namespace App\Exceptions;

use Illuminate\Contracts\Debug\ShouldntReport;
use Illuminate\Http\JsonResponse;
use RuntimeException;

/**
 * Eine fachliche Ablehnung: Text für den Akteur, feste Kennung des Falls und Statuscode.
 */
class RejectedException extends RuntimeException implements ShouldntReport
{
    /**
     * @param  array<string, mixed>  $details  weitere Felder der Antwort
     */
    public function __construct(
        public readonly int $status,
        public readonly string $errorCode,
        string $message,
        public readonly array $details = [],
    ) {
        parent::__construct($message);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'code' => $this->errorCode,
            ...$this->details,
        ], $this->status);
    }
}
