<?php

namespace App\Models;

use App\Support\Multitenancy\BelongsToGym;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trainer extends Model
{
    use HasFactory, HasUuids, SoftDeletes, BelongsToGym;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'gym_id',
        'branch_ids',
        'bio',
        'certifications',
        'specializations',
        'max_trainees',
        'availability',
        'rating_avg',
    ];

    protected function casts(): array
    {
        return [
            'branch_ids' => 'json',
            'bio' => 'json',
            'certifications' => 'json',
            'specializations' => 'json',
            'availability' => 'json',
            'rating_avg' => 'decimal:2',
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

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
