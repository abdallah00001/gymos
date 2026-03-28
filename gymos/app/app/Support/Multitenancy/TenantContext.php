<?php

namespace App\Support\Multitenancy;

/**
 * Singleton holding the current tenant context per request.
 * Resolved from the authenticated user in SetTenantContext middleware.
 */
class TenantContext
{
    public ?string $gymId = null;
    public ?string $branchId = null;
    public ?string $userId = null;

    public function set(string $gymId, ?string $branchId, string $userId): void
    {
        $this->gymId = $gymId;
        $this->branchId = $branchId;
        $this->userId = $userId;
    }

    public function isResolved(): bool
    {
        return $this->gymId !== null;
    }

    public function reset(): void
    {
        $this->gymId = null;
        $this->branchId = null;
        $this->userId = null;
    }
}
