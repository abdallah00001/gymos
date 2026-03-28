<?php

namespace App\Support\Multitenancy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Auto-scopes queries to gym_id AND branch_id.
 * Used on branch-level entities (members, check-in logs, etc.).
 */
trait BelongsToGymAndBranch
{
    public static function bootBelongsToGymAndBranch(): void
    {
        static::addGlobalScope('gym', function (Builder $builder) {
            $tenant = app(TenantContext::class);

            if ($tenant->isResolved()) {
                $builder->where($builder->getModel()->getTable().'.gym_id', $tenant->gymId);
            }
        });

        static::addGlobalScope('branch', function (Builder $builder) {
            $tenant = app(TenantContext::class);

            if ($tenant->isResolved() && $tenant->branchId) {
                $builder->where($builder->getModel()->getTable().'.branch_id', $tenant->branchId);
            }
        });

        static::creating(function (Model $model) {
            $tenant = app(TenantContext::class);

            if ($tenant->isResolved()) {
                if (empty($model->gym_id)) {
                    $model->gym_id = $tenant->gymId;
                }
                if (empty($model->branch_id) && $tenant->branchId) {
                    $model->branch_id = $tenant->branchId;
                }
            }
        });
    }
}
