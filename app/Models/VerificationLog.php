<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerificationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'innovation_id',
        'user_id',
        'action',
        'notes',
    ];

    /**
     * Relasi: Log ini milik satu Inovasi.
     */
    public function innovation(): BelongsTo
    {
        return $this->belongsTo(Innovation::class);
    }

    /**
     * Relasi: Log ini dibuat oleh seorang User (Staf/Reviewer).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
