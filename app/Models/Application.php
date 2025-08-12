<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    use HasFactory;
    protected $fillable = [
    'internship_id',
    'user_id',
    'cv',
    ];

    public function internship()
    {
        return $this->belongsTo(Internship::class);
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

