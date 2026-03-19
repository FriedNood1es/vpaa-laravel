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
        Schema::create('course_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_course_id')->constrained()->onDelete('cascade');
            $table->decimal('midterm_pass_rate', 5, 2)->nullable();
            $table->decimal('final_pass_rate', 5, 2)->nullable();
            $table->decimal('midterm_item_average', 5, 2)->nullable();
            $table->decimal('final_item_average', 5, 2)->nullable();
            $table->decimal('overall_item_average', 5, 2)->nullable();
            $table->text('problem_description')->nullable();
            $table->text('recommended_solution')->nullable();
            $table->timestamps();
            
            $table->index('subject_course_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_analyses');
    }
};
