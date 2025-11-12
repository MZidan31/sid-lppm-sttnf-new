<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    /**
     * Relasi: Satu Kategori memiliki banyak Inovasi.
     */
    public function innovations(): HasMany
    {
        return $this->hasMany(Innovation::class);
    }
}
