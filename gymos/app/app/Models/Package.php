<?php

namespace App\Models;

use App\Support\Multitenancy\BelongsToGym;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Package extends Model
{
    use HasFactory, HasUuids, SoftDeletes, BelongsToGym;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'gym_id',
        'name',
        'description',
        'duration_days',
        'price',
        'price_history',
        'includes_trainer',
        'class_credits_per_month',
        'max_freeze_days',
        'max_freeze_events',
        'branch_ids',
        'tier_badge',
        'feature_list',
        'display_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'json',
            'description' => 'json',
            'price_history' => 'json',
            'branch_ids' => 'json',
            'feature_list' => 'json',
            'price' => 'decimal:2',
            'includes_trainer' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
