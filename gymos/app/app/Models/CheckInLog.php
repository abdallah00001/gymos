<?php

namespace App\Models;

use App\Support\Multitenancy\BelongsToGymAndBranch;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckInLog extends Model
{
    use HasUuids, BelongsToGymAndBranch;

    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'gym_id',
        'branch_id',
        'member_id',
        'scanner_device_id',
        'staff_id',
        'method',
        'checked_in_at',
        'checked_out_at',
        'session_duration_min',
        'ip_address',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'metadata' => 'json',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function scannerDevice(): BelongsTo
    {
        return $this->belongsTo(ScannerDevice::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
