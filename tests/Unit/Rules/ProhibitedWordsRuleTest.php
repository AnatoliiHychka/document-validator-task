<?php

use App\Rules\ProhibitedWordsRule;
use App\DTO\Document;
use Tests\Fixtures\MockData;

describe('ProhibitedWordsRule', function () {
    it('validates documents with no prohibited words', function () {
        $rule = MockData::prohibitedWordsRule();
        $document = MockData::validSmallDocument();

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeTrue()
            ->and($result->errors)->toBeEmpty();
    });

    it('rejects documents containing prohibited words', function () {
        $rule = MockData::prohibitedWordsRule(['confidential']);
        $document = MockData::documentWithProhibitedWords();

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->not->toBeEmpty()
            ->and($result->errors[0])->toContain('confidential');
    });

    it('performs case-insensitive matching', function () {
        $rule = new ProhibitedWordsRule(['CONFIDENTIAL']);
        $document = new Document(
            id: 'doc_case_test',
            tenantId: 'test',
            content: 'This is confidential information',
            metadata: []
        );

        $result = $rule->validate($document);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->not->toBeEmpty();
    });

    it('matches words as substrings (current behavior)', function () {
        $rule = new ProhibitedWordsRule(['test']);
        $document = new Document(
            id: 'doc_substring',
            tenantId: 'test',
            content: 'This is a contest and a testing ground',
            metadata: []
        );

        $result = $rule->validate($document);

        // Current implementation uses stripos which finds substrings
        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->toHaveCount(1); // Only one error for 'test' word
    });


});

