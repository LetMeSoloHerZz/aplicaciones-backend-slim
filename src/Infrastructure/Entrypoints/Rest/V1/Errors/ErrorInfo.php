<?php

declare(strict_types=1);

namespace App\Infrastructure\Entrypoints\Rest\V1\Errors;

final readonly class ErrorInfo
{
    /**
     * @param list<string> $details
     * @param array<string, string> $headers
     */
    public function __construct(
        public int $status,
        public string $code,
        public string $message,
        public array $details = [],
        public array $headers = [],
    ) {
    }
}
