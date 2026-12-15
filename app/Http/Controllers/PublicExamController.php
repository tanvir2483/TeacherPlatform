<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Exam;
use Illuminate\Http\Request;

class PublicExamController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Teacher Public Landing Page
    |--------------------------------------------------------------------------
    */

    public function landing(string $teacher_slug)
    {
        // Find teacher using public slug.

        $teacher = User::where(
            'teacher_slug',
            $teacher_slug
        )->firstOrFail();


        // Find this teacher's active exam.

        $exam = $teacher->exams()
            ->where('is_active', true)
            ->first();


        return view('public.teacher-landing', compact(
            'teacher',
            'exam'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Validate Student Information and Exam Code
    |--------------------------------------------------------------------------
    */

    public function start(Request $request, string $teacher_slug)
    {
        $teacher = User::where(
            'teacher_slug',
            $teacher_slug
        )->firstOrFail();


        $validated = $request->validate([

            'student_name' => [
                'required',
                'string',
                'max:255'
            ],

            'student_roll' => [
                'required',
                'string',
                'max:100'
            ],

            'exam_code' => [
                'required',
                'string',
                'max:50'
            ],

        ]);


        // Retrieve only this teacher's active exam.

        $exam = $teacher->exams()
            ->where('is_active', true)
            ->where('exam_code', $validated['exam_code'])
            ->first();


        // Invalid exam code or no active exam.

        if (!$exam) {

            return back()
                ->withInput(
                    $request->only(
                        'student_name',
                        'student_roll'
                    )
                )
                ->withErrors([
                    'exam_code' => 'Invalid Code. Please check your examination code.'
                ]);
        }

        // Do not allow students to enter an exam without questions.

if (!$exam->questions()->exists()) {

    return back()
        ->withInput(
            $request->only(
                'student_name',
                'student_roll'
            )
        )
        ->withErrors([
            'exam_code' => 'This examination does not have any questions yet.'
        ]);

}


        // Check examination time.

        $now = now();

        if ($now->lt($exam->start_time)) {

            return back()->withErrors([
                'exam_code' => 'This examination has not started yet.'
            ]);
        }

        if ($now->gt($exam->end_time)) {

            return back()->withErrors([
                'exam_code' => 'This examination has already ended.'
            ]);
        }


        // Check if this student has already submitted.

        $alreadySubmitted = $exam->submissions()
            ->where('teacher_id', $teacher->id)
            ->where('student_roll', $validated['student_roll'])
            ->exists();

        if ($alreadySubmitted) {

            return back()->withErrors([
                'student_roll' => 'You have already submitted this examination.'
            ]);
        }


        // Save examination session.

        session()->put('student_exam', [

            'teacher_id' => $teacher->id,

            'exam_id' => $exam->id,

            'student_name' => $validated['student_name'],

            'student_roll' => $validated['student_roll'],

        ]);


        return redirect()->route('student.exam.show', [
            'teacher_slug' => $teacher->teacher_slug
        ]);
    }
}
