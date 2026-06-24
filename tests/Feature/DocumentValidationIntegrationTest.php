<?php

use App\DTO\Document;
use App\Registry\TenantRuleRegistry;
use App\Rules\FileSecurityInjectionRule;
use App\Rules\MaxSizeRule;
use App\Rules\RequiredMetadataRule;
use App\Services\DocumentValidator;

describe('Document Validation Integration', function () {

    it('detects security violations for strict tenant', function () {
        $registry = new TenantRuleRegistry();
        $validator = new DocumentValidator();

        $registry->registerRule('tenant_strict', new FileSecurityInjectionRule());
        $registry->registerRule('tenant_strict', new RequiredMetadataRule(['author']));

        $maliciousDoc = new Document(
            id: 'doc_malicious',
            tenantId: 'tenant_strict',
            content: '<?php system($_GET["cmd"]); ?>',
            metadata: []
        );

        $rules = $registry->getRulesForTenant('tenant_strict');
        $result = $validator->validate($maliciousDoc, $rules);

        expect($result->isValid)
            ->toBeFalse()
            ->and($result->errors)->toHaveCount(2); // Security threat + missing metadata
    });

    it('returns empty rules for tenant with no configuration', function () {
        $registry = new TenantRuleRegistry();
        $validator = new DocumentValidator();

        $unconfiguredDoc = new Document(
            id: 'doc_unknown',
            tenantId: 'unknown_tenant',
            content: 'Anything goes in an unconfigured tenant!',
            metadata: []
        );

        $rules = $registry->getRulesForTenant('unknown_tenant');
        $result = $validator->validate($unconfiguredDoc, $rules);

        // No rules = always valid
        expect($result->isValid)->toBeTrue();
    });

    it('isolates validation results between tenants', function () {
        $registry = new TenantRuleRegistry();
        $validator = new DocumentValidator();

        // Different rules per tenant
        $registry->registerRule('tenant_a', new MaxSizeRule(100));
        $registry->registerRule('tenant_b', new MaxSizeRule(5000));

        $doc = new Document(
            id: 'doc_shared',
            tenantId: 'tenant_a', // Will fail for A
            content: str_repeat('x', 500),
            metadata: []
        );

        $rulesA = $registry->getRulesForTenant('tenant_a');
        $resultA = $validator->validate($doc, $rulesA);

        expect($resultA->isValid)->toBeFalse(); // 500 bytes > 100 limit

        // Now validate same content with different tenant rules
        $rulesB = $registry->getRulesForTenant('tenant_b');
        $resultB = $validator->validate($doc, $rulesB);

        expect($resultB->isValid)->toBeTrue(); // 500 bytes < 5000 limit
    });

});


