<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchLog extends Model
{
    use HasFactory;

    protected $fillable = ['search_term'];

    // This model doesn't need the updated_at column
    // public $timestamps = false;
     const UPDATED_AT = null;
}
