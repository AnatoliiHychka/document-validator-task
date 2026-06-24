<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\RuleInterface;
use App\DTO\Document;
use App\DTO\ValidationResult;

class DocumentValidator
{
    /**
     * @param array<int, RuleInterface> $rules
     */
    public function validate(Document $document, array $rules): ValidationResult
    {
        $errors = [];

        foreach ($rules as $rule) {
            $result = $rule->validate($document);
            if (!$result->isValid) {
                $errors = array_merge($errors, $result->errors);
            }
        }

        return new ValidationResult(empty($errors), $errors);
    }
}