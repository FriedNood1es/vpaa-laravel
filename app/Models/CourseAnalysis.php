<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseAnalysis extends Model
{
    protected $fillable = [
        'subject_course_id',
        'midterm_pass_rate',
        'final_pass_rate',
        'midterm_item_average',
        'final_item_average',
        'overall_item_average',
        'problem_description',
        'recommended_solution',
    ];

    protected $casts = [
        'midterm_pass_rate' => 'decimal:2',
        'final_pass_rate' => 'decimal:2',
        'midterm_item_average' => 'decimal:2',
        'final_item_average' => 'decimal:2',
        'overall_item_average' => 'decimal:2',
    ];

    public function subjectCourse()
    {
        return $this->belongsTo(SubjectCourse::class);
    }
}
