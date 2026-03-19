<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_course_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->enum('exam_type', ['midterm', 'final']);
            $table->string('academic_year');
            $table->string('semester');
            $table->json('item_matrix_data')->nullable();
            $table->json('master_list_data')->nullable();
            $table->timestamps();
            
            $table->index(['subject_course_id', 'exam_type']);
            $table->index(['teacher_id', 'exam_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
