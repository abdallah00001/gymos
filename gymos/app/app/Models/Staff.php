<?php

namespace App\Models;

use App\Support\Multitenancy\BelongsToGymAndBranch;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use HasFactory, HasUuids, SoftDeletes, BelongsToGymAndBranch;

    protected $table = 'staff';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'gym_id',
        'branch_id',
        'employment_type',
        'hire_date',
        'commission_rate',
        'leave_balance',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'commission_rate' => 'json',
            'leave_balance' => 'json',
            'hire_date' => 'date',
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
}
