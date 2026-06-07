<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_competition',
        'name',
        'category',
        'description',
        'start_date',
        'end_date',
        'registration_deadline',
        'location',
        'quota',
        'registration_fee',
        'image',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'registration_deadline' => 'date',
        'registration_fee' => 'decimal:2',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function registeredCount()
    {
        return $this->registrations()->count();
    }

    public function remainingQuota()
    {
        return $this->quota - $this->registeredCount();
    }
}
