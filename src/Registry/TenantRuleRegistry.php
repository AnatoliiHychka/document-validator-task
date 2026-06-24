<?php

declare(strict_types=1);

namespace App\Registry;

use App\Contracts\RuleInterface;

class TenantRuleRegistry
{
    /** @var array<string, array<int, RuleInterface>> */
    private array $tenantRules = [];

    public function registerRule(string $tenantId, RuleInterface $rule): void
    {
        $this->tenantRules[$tenantId][] = $rule;
    }

    /**
     * @return array<int, RuleInterface>
     */
    public function getRulesForTenant(string $tenantId): array
    {
        return $this->tenantRules[$tenantId] ?? [];
    }
}