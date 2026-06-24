# Multi-Tenant Document Validation Engine

Framework-agnostic PHP component for validating uploaded documents per tenant configuration.

## Brief Design Reasoning

The design is built around extension without core rewrites. Each validation rule implements `RuleInterface`, so
constraints are isolated and composable.`DocumentValidator` only orchestrates rule execution and error aggregation,
which keeps control flow simple and avoids growing `if/else` logic as new rules are added

Tenant-specific behavior is handled by `TenantRuleRegistry`, not inside rule classes. That keeps rules reusable across
tenants and keeps policy wiring separate from validation logic. `Document` and `ValidationResult` are immutable DTOs,
which keeps data flow predictable and makes tests easier to reason about

## Requirements

- PHP 8.2+
- Composer

## Setup

```bash
composer install
```

## Run Tests

```bash
php vendor/bin/pest
```

## Run Integration Demo

```bash
php run_integration.php
```

## Project Structure

- `src/Contracts` - rule contracts
- `src/DTO` - immutable input/output models
- `src/Rules` - validation rule implementations
- `src/Registry` - tenant-to-rules mapping
- `src/Services` - validator orchestration
- `tests/Unit` - isolated unit tests
- `tests/Feature` - integration-style scenarios
- `tests/Fixtures` - reusable mock data