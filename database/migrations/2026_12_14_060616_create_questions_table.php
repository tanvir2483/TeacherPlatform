<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('exam_id')
                ->constrained('exams')
                ->cascadeOnDelete();

            $table->longText('question_text');

            $table->longText('teacher_answer');

            $table->decimal('marks', 8, 2);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
