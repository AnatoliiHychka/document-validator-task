<?php

declare(strict_types=1);

namespace App\Rules;

use App\Contracts\RuleInterface;
use App\DTO\Document;
use App\DTO\ValidationResult;

class RequiredMetadataRule implements RuleInterface
{
    /** @param array<int, string> $requiredFields */
    public function __construct(private readonly array $requiredFields) {}

    public function validate(Document $document): ValidationResult
    {
        $errors = [];
        foreach ($this->requiredFields as $field) {
            // Check if key exists AND is not an empty string
            if (!array_key_exists($field, $document->metadata) || $document->metadata[$field] === '') {
                $errors[] = "Missing required metadata field: '{$field}'";
            }
        }

        return new ValidationResult(empty($errors), $errors);
    }
}