<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'subject_course_id',
        'teacher_id',
        'exam_type',
        'academic_year',
        'semester',
        'item_matrix_data',
        'master_list_data',
    ];

    protected $casts = [
        'item_matrix_data' => 'array',
        'master_list_data' => 'array',
    ];

    public function subjectCourse()
    {
        return $this->belongsTo(SubjectCourse::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function studentResults()
    {
        return $this->hasMany(StudentResult::class);
    }
}
