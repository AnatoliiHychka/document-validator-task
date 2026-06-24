<?php

declare(strict_types=1);

namespace App\Rules;

use App\Contracts\RuleInterface;
use App\DTO\Document;
use App\DTO\ValidationResult;

class MaxSizeRule implements RuleInterface
{
    public function __construct(private readonly int $maxBytes) {}

    public function validate(Document $document): ValidationResult
    {
        $size = strlen($document->content);
        if ($size > $this->maxBytes) {
            return new ValidationResult(false, ["Document exceeds maximum size of {$this->maxBytes} bytes (Current: {$size} bytes)"]);
        }

        return new ValidationResult(true);
    }
}