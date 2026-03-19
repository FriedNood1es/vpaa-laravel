<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentResult extends Model
{
    protected $fillable = [
        'exam_id',
        'student_name',
        'student_id_number',
        'total_score',
        'total_items',
        'percentage_score',
        'passed',
        'item_scores',
    ];

    protected $casts = [
        'item_scores' => 'array',
        'passed' => 'boolean',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}
