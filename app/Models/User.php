<?php

namespace App\Models;

// Gunakan Enum yang baru kita buat
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Tambahkan 'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        // Casting 'role' ke Enum
        'role' => UserRole::class,
    ];

    /**
     * Relasi: Seorang User (Dosen/Mhs) memiliki banyak Inovasi.
     */
    public function innovations(): HasMany
    {
        return $this->hasMany(Innovation::class);
    }

    /**
     * Relasi: Seorang User (Staf/Reviewer) memiliki banyak log verifikasi.
     */
    public function verificationLogs(): HasMany
    {
        return $this->hasMany(VerificationLog::class);
    }
}
