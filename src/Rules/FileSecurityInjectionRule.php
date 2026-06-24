<?php

declare(strict_types=1);

namespace App\Rules;

use App\Contracts\RuleInterface;
use App\DTO\Document;
use App\DTO\ValidationResult;

class FileSecurityInjectionRule implements RuleInterface
{
    public function validate(Document $document): ValidationResult
    {
        $dangerousPatterns = [
            '<?php',
            'eval(',
            'base64_decode',
            '<script>',
        ];

        $errors = [];
        foreach ($dangerousPatterns as $pattern) {
            if (stripos($document->content, $pattern) !== false) {
                $errors[] = "Security Threat Detected: Malicious injection pattern '{$pattern}' found in content";
            }
        }

        return new ValidationResult(empty($errors), $errors);
    }
}