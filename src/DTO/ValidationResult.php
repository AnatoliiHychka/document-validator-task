<?php

declare(strict_types=1);

namespace App\DTO;

class ValidationResult
{
    /**
     * @param array<int, string> $errors
     */
    public function __construct(
        public readonly bool $isValid,
        public readonly array $errors = []
    ) {}
}