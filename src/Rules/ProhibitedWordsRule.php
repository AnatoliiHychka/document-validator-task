<?php

declare(strict_types=1);

namespace App\Rules;

use App\Contracts\RuleInterface;
use App\DTO\Document;
use App\DTO\ValidationResult;

class ProhibitedWordsRule implements RuleInterface
{
    /** @param array<int, string> $prohibitedWords */
    public function __construct(private readonly array $prohibitedWords) {}

    public function validate(Document $document): ValidationResult
    {
        $errors = [];
        foreach ($this->prohibitedWords as $word) {
            if (stripos($document->content, $word) !== false) {
                $errors[] = "Document contains prohibited word: '{$word}'";
            }
        }

        return new ValidationResult(empty($errors), $errors);
    }
}