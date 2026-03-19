<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectCourse extends Model
{
    protected $fillable = [
        'department_id',
        'course_code',
        'course_description',
        'section',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    public function courseAnalysis()
    {
        return $this->hasOne(CourseAnalysis::class);
    }
}
