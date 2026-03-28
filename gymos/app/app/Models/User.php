<?php

namespace App\Models;

use App\Domain\Enums\UserType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable, HasRoles, SoftDeletes, LogsActivity;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'gym_id',
        'type',
        'name',
        'email',
        'phone',
        'national_id_enc',
        'password',
        'avatar_path',
        'locale',
        'notification_prefs',
        'metadata',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'national_id_enc',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'json',
            'notification_prefs' => 'json',
            'metadata' => 'json',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'type' => UserType::class,
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'type', 'is_active'])
            ->logOnlyDirty();
    }

    // --- Relationships ---

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class);
    }

    public function staffProfile(): HasOne
    {
        return $this->hasOne(Staff::class);
    }

    public function trainerProfile(): HasOne
    {
        return $this->hasOne(Trainer::class);
    }

    public function memberProfile(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    // --- Accessors ---

    public function getLocalizedNameAttribute(): string
    {
        $locale = app()->getLocale();
        $name = $this->name;

        if (is_array($name)) {
            return $name[$locale] ?? $name['en'] ?? '';
        }

        return $name ?? '';
    }
}
