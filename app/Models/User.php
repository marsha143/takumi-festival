<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

protected $fillable = [
    'role_id',
    'name',
    'email',
    'phone',
    'institution',
    'password',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

public function role(): BelongsTo
{
    return $this->belongsTo(Role::class);
}

public function hasRole(string $role): bool
{
    return $this->role && $this->role->name === $role;
}

    public function participant()
    {
        return $this->hasOne(Participant::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}