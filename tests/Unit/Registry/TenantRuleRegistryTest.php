<?php

use App\Registry\TenantRuleRegistry;
use Tests\Fixtures\MockData;

describe('TenantRuleRegistry', function () {
    it('registers rules for tenants', function () {
        $registry = new TenantRuleRegistry();
        $rule = MockData::maxSizeRuleSmall();

        $registry->registerRule('tenant_a', $rule);
        $rules = $registry->getRulesForTenant('tenant_a');

        expect($rules)
            ->toHaveCount(1)
            ->and($rules[0])->toBe($rule);
    });

    it('isolates rules between different tenants', function () {
        $registry = new TenantRuleRegistry();
        $ruleA = MockData::maxSizeRuleSmall();
        $ruleB = MockData::maxSizeRuleLarge(5000);

        $registry->registerRule('tenant_a', $ruleA);
        $registry->registerRule('tenant_b', $ruleB);

        $rulesA = $registry->getRulesForTenant('tenant_a');
        $rulesB = $registry->getRulesForTenant('tenant_b');

        expect($rulesA)
            ->toHaveCount(1)
            ->and($rulesB)->toHaveCount(1)
            ->and($rulesA[0])->toBe($ruleA)
            ->and($rulesB[0])->toBe($ruleB);
    });

    it('returns empty array for non-existent tenant', function () {
        $registry = new TenantRuleRegistry();

        $rules = $registry->getRulesForTenant('non_existent_tenant');

        expect($rules)
            ->toBeArray()
            ->and($rules)->toBeEmpty();
    });

    it('maintains rule order for multiple registrations', function () {
        $registry = new TenantRuleRegistry();
        $rules = [
            MockData::maxSizeRuleSmall(),
            MockData::requiredMetadataRule(),
            MockData::prohibitedWordsRule(),
            MockData::fileSecurityRule(),
        ];

        foreach ($rules as $rule) {
            $registry->registerRule('tenant_x', $rule);
        }

        $retrievedRules = $registry->getRulesForTenant('tenant_x');

        expect($retrievedRules)->toHaveCount(4);
        for ($i = 0; $i < 4; $i++) {
            expect($retrievedRules[$i])->toBe($rules[$i]);
        }
    });
});

