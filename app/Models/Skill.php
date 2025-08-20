<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Internship;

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
    
    

    

 public function internships()
    {
        return $this->belongsToMany(Internship::class, 'internship_skill', 'skill_id', 'internship_id');
    }
}
