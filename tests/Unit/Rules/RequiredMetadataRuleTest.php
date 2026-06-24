<?php

use App\Rules\RequiredMetadataRule;
use App\DTO\Document;
use Tests\Fixtures\MockData;

describe('RequiredMetadataRule', function () {
    it('validates documents with all required fields', function () {
        $rule = MockData::requiredMetadataRule();
        $document = MockData::validSmallDocument();

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeTrue()
            ->and($result->errors)->toBeEmpty();
    });

    it('rejects documents missing required fields', function () {
        $rule = MockData::requiredMetadataRule(['author']);
        $document = MockData::documentWithMissingMetadata();

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->toHaveCount(1)
            ->and($result->errors[0])->toContain('author');
    });

    it('reports multiple missing fields', function () {
        $rule = new RequiredMetadataRule(['author', 'department', 'status']);
        $document = new Document(
            id: 'doc_multi_missing',
            tenantId: 'test',
            content: 'Content',
            metadata: ['author' => 'John']
        );

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->toHaveCount(2)
            ->and(implode('|', $result->errors))->toContain('department')
            ->and(implode('|', $result->errors))->toContain('status');
    });

    it('rejects fields with empty string values', function () {
        $rule = MockData::requiredMetadataRule(['author']);
        $document = MockData::documentWithEmptyStringMetadata();

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors[0])->toContain('author');
    });

    it('accepts fields with numeric string values like "0"', function () {
        $rule = new RequiredMetadataRule(['priority']);
        $document = new Document(
            id: 'doc_zero',
            tenantId: 'test',
            content: 'Content',
            metadata: ['priority' => '0']
        );

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeTrue()
            ->and($result->errors)->toBeEmpty();
    });


});

