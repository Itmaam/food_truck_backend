<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TOS extends Model
{
    //
    protected $fillable = [
        'content',
        'content_ar',
        'is_active',
    ];
    protected $casts = [
        'is_active' => 'boolean',
    ];
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
}
