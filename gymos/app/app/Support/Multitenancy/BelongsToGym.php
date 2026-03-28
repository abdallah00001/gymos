<?php

namespace App\Support\Multitenancy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Auto-scopes queries to the current tenant's gym_id.
 * Also sets gym_id on creating if TenantContext is resolved.
 */
trait BelongsToGym
{
    public static function bootBelongsToGym(): void
    {
        static::addGlobalScope('gym', function (Builder $builder) {
            $tenant = app(TenantContext::class);

            if ($tenant->isResolved()) {
                $builder->where($builder->getModel()->getTable().'.gym_id', $tenant->gymId);
            }
        });

        static::creating(function (Model $model) {
            $tenant = app(TenantContext::class);

            if ($tenant->isResolved() && empty($model->gym_id)) {
                $model->gym_id = $tenant->gymId;
            }
        });
    }
}
