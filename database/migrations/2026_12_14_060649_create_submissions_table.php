
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('exam_id')
                ->constrained('exams')
                ->cascadeOnDelete();

            $table->foreignId('teacher_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('student_name');

            $table->string('student_roll');

            $table->decimal('total_marks', 10, 2)->default(0);

            $table->decimal('obtained_marks', 10, 2)->default(0);

            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            $table->unique([
                'teacher_id',
                'exam_id',
                'student_roll'
            ], 'unique_student_exam_submission');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
