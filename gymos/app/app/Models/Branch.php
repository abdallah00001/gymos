<?php

namespace App\Models;

use App\Support\Multitenancy\BelongsToGym;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use HasFactory, HasUuids, SoftDeletes, BelongsToGym;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'gym_id',
        'name',
        'address',
        'phone',
        'settings',
        'manager_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'json',
            'address' => 'json',
            'settings' => 'json',
            'is_active' => 'boolean',
        ];
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }

    public function scannerDevices(): HasMany
    {
        return $this->hasMany(ScannerDevice::class);
    }
}
