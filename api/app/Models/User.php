<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'is_locked' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<SpecialistOffice, $this>
     */
    public function specialistOffice(): BelongsTo
    {
        return $this->belongsTo(SpecialistOffice::class);
    }

    /**
     * BR-006: Jede E-Mail-Adresse gehört zu höchstens einem Konto.
     * BR-007: Groß- und Kleinschreibung und Leerzeichen am Rand machen bei einer E-Mail-Adresse keinen Unterschied.
     *
     * Gespeichert wird immer die einheitliche Schreibweise; darauf liegt der eindeutige Index der Tabelle.
     */
    protected function email(): Attribute
    {
        return Attribute::make(set: fn (string $value) => Str::lower(Str::trim($value)));
    }
}
