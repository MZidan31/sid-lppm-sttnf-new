<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Innovation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'abstract',
        'status',
        'attachments_meta',
        'user_id',
        'category_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        // Otomatis cast kolom JSON ke array PHP
        'attachments_meta' => 'array',
    ];

    /**
     * Relasi: Inovasi ini dimiliki oleh seorang User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Inovasi ini termasuk dalam satu Kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: Inovasi ini memiliki banyak log verifikasi.
     */
    public function verificationLogs(): HasMany
    {
        return $this->hasMany(VerificationLog::class);
    }
}
