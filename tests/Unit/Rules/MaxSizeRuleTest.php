<?php

use App\Rules\MaxSizeRule;
use Tests\Fixtures\MockData;

describe('MaxSizeRule', function () {
    it('validates documents under size limit', function () {
        $rule = MockData::maxSizeRuleSmall();
        $document = MockData::validSmallDocument();

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeTrue()
            ->and($result->errors)->toBeEmpty();
    });

    it('handles document at exact boundary', function () {
        $content = str_repeat('a', 100);
        $document = new \App\DTO\Document(
            id: 'doc_boundary',
            tenantId: 'test',
            content: $content,
            metadata: []
        );
        $rule = new MaxSizeRule(100);

        $result = $rule->validate($document);

        expect($result->isValid)->toBeTrue();
    });

    it('rejects document one byte over boundary', function () {
        $content = str_repeat('a', 101);
        $document = new \App\DTO\Document(
            id: 'doc_over_boundary',
            tenantId: 'test',
            content: $content,
            metadata: []
        );
        $rule = new MaxSizeRule(100);

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->toHaveCount(1);
    });


    it('includes current and maximum size in error message', function () {
        $rule = new MaxSizeRule(20);
        $document = MockData::validSmallDocument();

        $result = $rule->validate($document);

        expect($result->errors[0])
            ->toContain('20 bytes')
            ->and($result->errors[0])->toMatch('/Current:.*bytes/');
    });
});



