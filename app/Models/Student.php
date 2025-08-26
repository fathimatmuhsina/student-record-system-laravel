<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_number',
        'name',
        'email',
        'address',
        'dob', // Changed from age to dob
        'course_id',
        'mobile_number',
        'guardian_name',
        'guardian_phone',
        'user_id',
    ];

    // Relations
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->hasMany(Subject::class);
    }

    // Accessor to calculate age from dob
    public function getAgeAttribute()
    {
        return $this->dob ? Carbon::parse($this->dob)->age : null;
    }
    // app/Models/Student.php
    public function marks()
    {
        return $this->hasMany(Mark::class);
    }

}
