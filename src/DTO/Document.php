<?php

declare(strict_types=1);

namespace App\DTO;

class Document
{
    /**
     * @param array<string, mixed> $metadata
     */
    public function __construct(
        public readonly string $id,
        public readonly string $tenantId,
        public readonly string $content,
        public readonly array $metadata
    ) {}
}