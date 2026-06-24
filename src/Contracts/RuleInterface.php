<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTO\Document;
use App\DTO\ValidationResult;

interface RuleInterface
{
    public function validate(Document $document): ValidationResult;
}