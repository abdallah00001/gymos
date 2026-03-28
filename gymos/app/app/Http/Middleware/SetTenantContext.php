<?php

namespace App\Http\Middleware;

use App\Support\Multitenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantContext
{
    public function __construct(private TenantContext $tenant) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->gym_id) {
            $branchId = session('current_branch_id');

            $this->tenant->set(
                gymId: $user->gym_id,
                branchId: $branchId,
                userId: $user->id,
            );
        }

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $this->tenant->reset();
    }
}
