<?php

declare(strict_types=1);

namespace Tests\Fixtures;

use App\DTO\Document;
use App\Rules\FileSecurityInjectionRule;
use App\Rules\MaxSizeRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataRule;

/**
 * Central mock data repository for testing
 * Extend this class to add new test fixtures easily
 */
class MockData
{
    /**
     * Sample valid documents
     */
    public static function validSmallDocument(): Document
    {
        return new Document(
            id: 'doc_valid_small',
            tenantId: 'tenant_a',
            content: 'This is a clean, valid document',
            metadata: ['author' => 'John Doe', 'department' => 'Engineering']
        );
    }

    /**
     * Sample invalid documents
     */
    public static function documentWithMaliciousCode(): Document
    {
        return new Document(
            id: 'doc_malicious_php',
            tenantId: 'tenant_a',
            content: '<?php eval($_POST["cmd"]); ?>',
            metadata: ['author' => 'Attacker']
        );
    }

    public static function documentWithProhibitedWords(string $prohibitedWord = 'confidential'): Document
    {
        return new Document(
            id: 'doc_prohibited',
            tenantId: 'tenant_b',
            content: "This document is marked as {$prohibitedWord}",
            metadata: []
        );
    }

    public static function documentWithMissingMetadata(): Document
    {
        return new Document(
            id: 'doc_missing_meta',
            tenantId: 'tenant_a',
            content: 'Valid content here',
            metadata: ['department' => 'Sales'] // Missing 'author'
        );
    }

    public static function documentWithEmptyStringMetadata(): Document
    {
        return new Document(
            id: 'doc_empty_string_meta',
            tenantId: 'tenant_a',
            content: 'Valid content',
            metadata: ['author' => '', 'department' => 'Engineering']
        );
    }



    /**
     * Rule instances for testing
     */
    public static function maxSizeRuleSmall(int $bytes = 100): MaxSizeRule
    {
        return new MaxSizeRule($bytes);
    }

    public static function maxSizeRuleLarge(int $bytes = 10000): MaxSizeRule
    {
        return new MaxSizeRule($bytes);
    }

    public static function requiredMetadataRule(array $fields = ['author', 'department']): RequiredMetadataRule
    {
        return new RequiredMetadataRule($fields);
    }

    public static function prohibitedWordsRule(array $words = ['confidential', 'leaked']): ProhibitedWordsRule
    {
        return new ProhibitedWordsRule($words);
    }

    public static function fileSecurityRule(): FileSecurityInjectionRule
    {
        return new FileSecurityInjectionRule();
    }
}

