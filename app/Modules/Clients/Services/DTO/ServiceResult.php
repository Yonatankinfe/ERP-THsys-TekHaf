<?php

declare(strict_types=1);

namespace App\Modules\Clients\Services\DTO;

final class ServiceResult
{
    private function __construct(
        public readonly bool $success,
        public readonly mixed $data = null,
        public readonly ?string $errorCode = null,
        public readonly ?string $message = null,
        public readonly array $errors = [],
    ) {
    }

    public static function ok(mixed $data = null, ?string $message = null): self
    {
        return new self(true, $data, null, $message);
    }

    public static function fail(string $errorCode, string $message, array $errors = []): self
    {
        return new self(false, null, $errorCode, $message, $errors);
    }
}