<?php
// app/Models/Subject.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'course_id', // which course this subject belongs to
        'teacher_id', // add this column to link subject to a teacher
    ];

    // Relation to course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relation to teacher
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    // Relation to marks
    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
}

