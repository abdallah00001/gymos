<?php

namespace App\Models;

use App\Support\Multitenancy\BelongsToGym;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromoCode extends Model
{
    use HasFactory, HasUuids, SoftDeletes, BelongsToGym;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'gym_id',
        'code',
        'discount_type',
        'value',
        'min_purchase',
        'max_uses',
        'used_count',
        'per_user_limit',
        'package_ids',
        'valid_from',
        'valid_until',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'package_ids' => 'json',
            'value' => 'decimal:2',
            'min_purchase' => 'decimal:2',
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
