<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'nim',
        'phone',
        'institution',
        'address',
        'student_id_card',
        'active_student_proof',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
    ];

    // ─── Relasi ───────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'user_id', 'user_id');
    }

    // ─── Accessor ─────────────────────────────────────────

    /**
     * Ambil 2 huruf pertama nama untuk avatar.
     * Contoh: "Putri Marshanda" → "PM"
     */
    public function getInitialsAttribute(): string
    {
        $words = array_filter(explode(' ', trim($this->full_name)));
        $words = array_values($words);

        $first  = strtoupper($words[0][0] ?? '');
        $second = strtoupper($words[1][0] ?? '');

        return $first . $second;
    }

    /**
     * Nama depan saja, untuk sapaan.
     * Contoh: "Putri Marshanda" → "Putri"
     */
    public function getFirstNameAttribute(): string
    {
        return explode(' ', trim($this->full_name))[0] ?? $this->full_name;
    }
}