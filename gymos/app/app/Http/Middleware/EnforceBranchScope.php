<?php

namespace App\Http\Middleware;

use App\Support\Multitenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceBranchScope
{
    public function __construct(private TenantContext $tenant) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->tenant->isResolved()) {
            abort(403, 'Tenant context not resolved.');
        }

        $user = $request->user();

        if ($this->tenant->branchId && $user) {
            // Super admins can access any branch within their gym
            if ($user->hasRole('super-admin')) {
                return $next($request);
            }

            // Verify user has access to the current branch
            $allowedBranches = $this->getAllowedBranches($user);

            if (! in_array($this->tenant->branchId, $allowedBranches)) {
                abort(403, 'Access denied for this branch.');
            }
        }

        return $next($request);
    }

    private function getAllowedBranches($user): array
    {
        return match ($user->type?->value) {
            'staff' => $user->staffProfile?->branch_id
                ? [$user->staffProfile->branch_id]
                : [],
            'trainer' => $user->trainerProfile?->branch_ids ?? [],
            'member' => $user->memberProfile?->branch_id
                ? [$user->memberProfile->branch_id]
                : [],
            default => [],
        };
    }
}
