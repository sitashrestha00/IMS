<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Skill extends Model
{
    use HasFactory;

protected $fillable = [
        'name',
        'skill_category', // Add this
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    

    


}
