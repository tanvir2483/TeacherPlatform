<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Exam;
use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\StudentAnswer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Symfony\Component\Process\Process;

class StudentExamController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Student Examination
    |--------------------------------------------------------------------------
    */

    public function show(string $teacher_slug)
    {
        // Retrieve teacher.

        $teacher = User::where(
            'teacher_slug',
            $teacher_slug
        )->firstOrFail();


        // Retrieve temporary student examination session.

        $studentData = session('student_exam');


        if (!$studentData) {

            return redirect()
                ->route('teacher.landing', $teacher_slug)
                ->withErrors([
                    'exam_code' => 'Please enter your examination information first.'
                ]);
        }


        // Verify teacher ownership.

        if ((int) $studentData['teacher_id'] !== (int) $teacher->id) {

            session()->forget('student_exam');

            abort(403, 'Invalid examination session.');
        }


        // Retrieve the examination.

        $exam = $teacher->exams()
            ->where('id', $studentData['exam_id'])
            ->where('is_active', true)
            ->first();


        if (!$exam) {

            session()->forget('student_exam');

            return redirect()
                ->route('teacher.landing', $teacher_slug)
                ->withErrors([
                    'exam_code' => 'This examination is no longer available.'
                ]);
        }


        // Verify examination time.

        if (now()->lt($exam->start_time) || now()->gt($exam->end_time)) {

            session()->forget('student_exam');

            return redirect()
                ->route('teacher.landing', $teacher_slug)
                ->withErrors([
                    'exam_code' => 'The examination is not currently available.'
                ]);
        }


        // Prevent already-submitted students from opening the exam.

        $alreadySubmitted = $exam->submissions()
            ->where('teacher_id', $teacher->id)
            ->where('student_roll', $studentData['student_roll'])
            ->exists();


        if ($alreadySubmitted) {

            session()->forget('student_exam');

            return redirect()
                ->route('teacher.landing', $teacher_slug)
                ->withErrors([
                    'student_roll' => 'You have already submitted this examination.'
                ]);
        }


        // Load only information that students are allowed to see.

        $questions = $exam->questions()
            ->select([
                'id',
                'exam_id',
                'question_text',
                'marks'
            ])
            ->orderBy('id')
            ->get();


        if ($questions->isEmpty()) {

            return redirect()
                ->route('teacher.landing', $teacher_slug)
                ->withErrors([
                    'exam_code' => 'This examination has no questions yet.'
                ]);
        }


        $totalMarks = $questions->sum('marks');


        return view('student.exam', compact(
            'teacher',
            'exam',
            'questions',
            'studentData',
            'totalMarks'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Display Student Information
    |--------------------------------------------------------------------------
    */

    public function studentInformation()
    {
        return session('student_exam');
    }
}
