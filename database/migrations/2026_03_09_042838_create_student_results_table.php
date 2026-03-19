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
        Schema::create('student_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->string('student_name');
            $table->string('student_id_number');
            $table->integer('total_score');
            $table->integer('total_items');
            $table->decimal('percentage_score', 5, 2);
            $table->boolean('passed');
            $table->json('item_scores')->nullable();
            $table->timestamps();
            
            $table->index(['exam_id', 'passed']);
            $table->index('student_id_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_results');
    }
};
