<?php

use App\DTO\Document;
use App\Rules\MaxSizeRule;
use App\Rules\FileSecurityInjectionRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataRule;
use App\Services\DocumentValidator;
use Tests\Fixtures\MockData;

describe('DocumentValidator', function () {
    it('passes validation when all rules are satisfied', function () {
        $document = new Document('1', 'tenant_1', 'Clean data', []);
        $rules = [new MaxSizeRule(50)];

        $validator = new DocumentValidator();
        $result = $validator->validate($document, $rules);

        expect($result->isValid)
            ->toBeTrue()
            ->and($result->errors)->toBeEmpty();
    });

    it('aggregates error messages when rules fail', function () {
        $document = new Document('2', 'tenant_1', '<?php malicious long payload content', []);
        $rules = [
            new MaxSizeRule(10),
            new FileSecurityInjectionRule()
        ];

        $validator = new DocumentValidator();
        $result = $validator->validate($document, $rules);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->toHaveCount(2)
            ->and($result->errors[0])->toContain('exceeds maximum size')
            ->and($result->errors[1])->toContain('Security Threat Detected');
    });

    it('returns valid result with empty rules array', function () {
        $document = MockData::validSmallDocument();
        $validator = new DocumentValidator();

        $result = $validator->validate($document, []);

        expect($result->isValid)
            ->toBeTrue()
            ->and($result->errors)->toBeEmpty();
    });

    it('collects all errors from multiple failing rules', function () {
        $document = new Document(
            id: 'test_multi_fail',
            tenantId: 'tenant',
            content: '<?php eval("dangerous"); ?> confidential leaked ' . str_repeat('x', 1000),
            metadata: ['department' => 'Sales']
        );

        $rules = [
            new MaxSizeRule(50),
            new FileSecurityInjectionRule(),
            new ProhibitedWordsRule(['confidential', 'leaked']),
            new RequiredMetadataRule(['author', 'department']),
        ];

        $validator = new DocumentValidator();
        $result = $validator->validate($document, $rules);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->toHaveCount(6)
            ->and(implode('|', $result->errors))->toContain('exceeds maximum size')
            ->and(implode('|', $result->errors))->toContain('Security Threat');
        // FileSecurityInjectionRule finds 2 patterns, ProhibitedWordsRule finds 2 words, MaxSizeRule 1, RequiredMetadataRule 1
    });


});