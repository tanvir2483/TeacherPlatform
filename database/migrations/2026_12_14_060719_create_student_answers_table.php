<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_answers', function (Blueprint $table) {

            $table->id();

            $table->foreignId('submission_id')
                ->constrained('submissions')
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained('questions')
                ->cascadeOnDelete();

            $table->longText('student_answer')->nullable();

            $table->decimal('match_percent', 5, 2)->default(0);

            $table->decimal('obtained_marks', 10, 2)->default(0);

            $table->timestamps();

            $table->unique([
                'submission_id',
                'question_id'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_answers');
    }
};
