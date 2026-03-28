<?php

namespace App\Models;

use App\Domain\Enums\SubscriptionStatus;
use App\Support\Multitenancy\BelongsToGymAndBranch;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use HasFactory, HasUuids, SoftDeletes, BelongsToGymAndBranch;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'gym_id',
        'branch_id',
        'member_id',
        'package_id',
        'enrolled_by_staff_id',
        'promo_code_id',
        'referral_code_used',
        'start_date',
        'end_date',
        'grace_until',
        'status',
        'auto_renew',
        'class_credits_remaining',
        'payment_reference',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'grace_until' => 'date',
            'status' => SubscriptionStatus::class,
            'auto_renew' => 'boolean',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function enrolledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enrolled_by_staff_id');
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function freezeEvents(): HasMany
    {
        return $this->hasMany(FreezeEvent::class);
    }
}
