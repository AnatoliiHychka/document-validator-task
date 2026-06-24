<?php

use App\Rules\FileSecurityInjectionRule;
use App\DTO\Document;
use Tests\Fixtures\MockData;

describe('FileSecurityInjectionRule', function () {
    it('validates clean documents', function () {
        $rule = MockData::fileSecurityRule();
        $document = MockData::validSmallDocument();

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeTrue()
            ->and($result->errors)->toBeEmpty();
    });

    it('detects PHP tags', function () {
        $rule = MockData::fileSecurityRule();
        $document = MockData::documentWithMaliciousCode();

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->not->toBeEmpty()
            ->and($result->errors[0])->toContain('Security Threat');
    });


    it('aggregates multiple security threats', function () {
        $rule = MockData::fileSecurityRule();
        $document = new Document(
            id: 'doc_multiple_threats',
            tenantId: 'test',
            content: '<?php eval("dangerous"); ?> and <script>alert("xss")</script>',
            metadata: []
        );

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeFalse()
            // Now aggregates all threats found
            ->and($result->errors)->toHaveCount(3); // <?php, eval(, <script>
    });

    it('detects patterns as substrings', function () {
        $rule = MockData::fileSecurityRule();
        $document = new Document(
            id: 'doc_substring_injection',
            tenantId: 'test',
            content: 'Please evaluate this code: evaluator_function();',
            metadata: []
        );

        $result = $rule->validate($document);

        // Current implementation looks for 'eval(' substring
        expect($result->isValid)->toBeTrue(); // "evaluate" is not "eval("
    });

});


