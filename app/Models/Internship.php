<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Internship extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'internships';

    // Specify the attributes that are mass assignable
    protected $fillable = [
        'title',
        'admin_id',
        'company_name',
        'email',
        'short_description',
        'deadline',
        'location',
        'work_type',
        'job_type',
        'duration',
        'salary',
        'job_description',
        'responsibilities',
        'category',
    ];

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'internship_skill', 'internship_id', 'skill_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function applications()
{
    // An internship can have many applications.
    // The 'applications' table has an 'internship_id' foreign key.
    return $this->hasMany(Application::class);
}

    public function savedByUsers()
{
    return $this->belongsToMany(User::class, 'saved_internships');
}

    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }

    // Optionally, if you have timestamps in your table
    public $timestamps = true;
}
