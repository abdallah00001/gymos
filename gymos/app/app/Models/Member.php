<?php

namespace App\Models;

use App\Support\Multitenancy\BelongsToGymAndBranch;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, HasUuids, SoftDeletes, BelongsToGymAndBranch;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'gym_id',
        'branch_id',
        'trainer_id',
        'dob',
        'gender',
        'emergency_contact',
        'health_flags',
        'fitness_experience',
        'referral_code',
        'loyalty_points',
        'loyalty_tier',
        'enrolled_by_staff_id',
    ];

    protected function casts(): array
    {
        return [
            'emergency_contact' => 'json',
            'health_flags' => 'json',
            'dob' => 'date',
            'loyalty_points' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function enrolledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enrolled_by_staff_id');
    }
}
