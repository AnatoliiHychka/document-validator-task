<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\DTO\Document;
use App\Registry\TenantRuleRegistry;
use App\Rules\MaxSizeRule;
use App\Rules\ProhibitedWordsRule;
use App\Rules\RequiredMetadataRule;
use App\Rules\FileSecurityInjectionRule;
use App\Services\DocumentValidator;

echo "=== Multi-Tenant Document Validation Engine ===\n\n";

// Initialize registry and validator
$registry = new TenantRuleRegistry();
$validator = new DocumentValidator();

// Configure validation rules for Tenant A
echo ">>> Configuring Tenant A (Strict Security Profile)\n";
$registry->registerRule('tenant_a', new MaxSizeRule(100));
$registry->registerRule('tenant_a', new FileSecurityInjectionRule());
$registry->registerRule('tenant_a', new RequiredMetadataRule(['author']));
echo "   - Max document size: 100 bytes\n";
echo "   - Security injection patterns blocked\n";
echo "   - Required metadata: author\n\n";

// Configure validation rules for Tenant B
echo ">>> Configuring Tenant B (Content Compliance Profile)\n";
$registry->registerRule('tenant_b', new ProhibitedWordsRule(['confidential', 'leaked', 'secret']));
$registry->registerRule('tenant_b', new MaxSizeRule(1000));
echo "   - Prohibited words: confidential, leaked, secret\n";
echo "   - Max document size: 1000 bytes\n\n";

// --- DEMO 1: Malicious PHP Code Detected ---
echo "--- DEMO 1: Security Threat Detection (Tenant A) ---\n";
$maliciousDoc = new Document(
    'doc_001',
    'tenant_a',
    '<?php eval($_POST["cmd"]); ?>',
    ['author' => 'Attacker']
);
$rulesA = $registry->getRulesForTenant($maliciousDoc->tenantId);
$resultA = $validator->validate($maliciousDoc, $rulesA);

printValidationResult($resultA, $maliciousDoc);

// --- DEMO 2: Oversized Document ---
echo "\n--- DEMO 2: Size Limit Enforcement (Tenant A) ---\n";
$oversizedDoc = new Document(
    'doc_002',
    'tenant_a',
    str_repeat('This is a very long document. ', 10), // ~300 bytes
    ['author' => 'Legal Team']
);
$rulesA = $registry->getRulesForTenant($oversizedDoc->tenantId);
$resultA = $validator->validate($oversizedDoc, $rulesA);

printValidationResult($resultA, $oversizedDoc);

// --- DEMO 3: Missing Required Metadata ---
echo "\n--- DEMO 3: Required Metadata Validation (Tenant A) ---\n";
$missingMetadata = new Document(
    'doc_003',
    'tenant_a',
    'Document content without required metadata',
    [] // No 'author' field
);
$rulesA = $registry->getRulesForTenant($missingMetadata->tenantId);
$resultA = $validator->validate($missingMetadata, $rulesA);

printValidationResult($resultA, $missingMetadata);

// --- DEMO 4: Valid Document for Tenant A ---
echo "\n--- DEMO 4: Valid Document (Tenant A) ---\n";
$validDocA = new Document(
    'doc_004',
    'tenant_a',
    'Clean business document for processing',
    ['author' => 'Finance Department', 'department' => 'Accounting']
);
$rulesA = $registry->getRulesForTenant($validDocA->tenantId);
$resultA = $validator->validate($validDocA, $rulesA);

printValidationResult($resultA, $validDocA);

// --- DEMO 5: Prohibited Word Detection ---
echo "\n--- DEMO 5: Content Policy Enforcement (Tenant B) ---\n";
$prohibitedDoc = new Document(
    'doc_005',
    'tenant_b',
    'This confidential information should not be leaked to competitors',
    []
);
$rulesB = $registry->getRulesForTenant($prohibitedDoc->tenantId);
$resultB = $validator->validate($prohibitedDoc, $rulesB);

printValidationResult($resultB, $prohibitedDoc);

// --- DEMO 6: Valid Document for Tenant B ---
echo "\n--- DEMO 6: Valid Document (Tenant B) ---\n";
$validDocB = new Document(
    'doc_006',
    'tenant_b',
    'Public statement regarding our new product release this quarter',
    []
);
$rulesB = $registry->getRulesForTenant($validDocB->tenantId);
$resultB = $validator->validate($validDocB, $rulesB);

printValidationResult($resultB, $validDocB);

// --- DEMO 7: Unconfigured Tenant ---
echo "\n--- DEMO 7: Unconfigured Tenant (Automatic Pass) ---\n";
$unknownTenantDoc = new Document(
    'doc_007',
    'tenant_unknown',
    'This document could contain anything since tenant has no rules configured',
    []
);
$rulesUnknown = $registry->getRulesForTenant($unknownTenantDoc->tenantId);
$resultUnknown = $validator->validate($unknownTenantDoc, $rulesUnknown);

echo "Tenant ID: {$unknownTenantDoc->tenantId}\n";
echo "Content: {$unknownTenantDoc->content}\n";
echo "Configuration Rules: " . (empty($rulesUnknown) ? "NONE" : count($rulesUnknown)) . "\n";
printValidationResult($resultUnknown, null);

echo "\n=== End of Integration Demo ===\n";

/**
 * Helper function to display validation results consistently
 */
function printValidationResult($result, ?Document $document): void
{
    if ($document) {
        echo "Document ID: {$document->id}\n";
        echo "Tenant ID: {$document->tenantId}\n";
        echo "Content Preview: " . substr($document->content, 0, 50) . (strlen($document->content) > 50 ? '...' : '') . "\n";
        echo "Content Size: " . strlen($document->content) . " bytes\n";
    }

    echo "Validation Result: " . ($result->isValid ? "✓ VALID" : "✗ INVALID") . "\n";

    if (!empty($result->errors)) {
        echo "Errors:\n";
        foreach ($result->errors as $index => $error) {
            echo "  " . ($index + 1) . ". " . $error . "\n";
        }
    }
}

