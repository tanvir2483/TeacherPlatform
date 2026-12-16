<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Exam;
use App\Models\Submission;
// use App\Models\StudentAnswer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;

use Illuminate\Database\QueryException;

// use Symfony\Component\Process\Process;


class StudentExamController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Student Examination
    |--------------------------------------------------------------------------
    */

    public function show(string $teacher_slug)
    {
        $teacher = User::where(
            'teacher_slug',
            $teacher_slug
        )->firstOrFail();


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


        // Retrieve only this teacher's active exam.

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


        // Check examination time.

        if (now()->lt($exam->start_time) || now()->gt($exam->end_time)) {

            session()->forget('student_exam');

            return redirect()
                ->route('teacher.landing', $teacher_slug)
                ->withErrors([
                    'exam_code' => 'The examination is not currently available.'
                ]);
        }


        // Prevent duplicate examination.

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


        // Never expose teacher_answer to students.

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
                    'exam_code' => 'This examination has no questions.'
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
    | Submit Examination and Check Answers
    |--------------------------------------------------------------------------
    */







    public function submit(Request $request, string $teacher_slug)
{
    // --------------------------------------------------
    // 1. Retrieve Teacher
    // --------------------------------------------------

    $teacher = User::where(
        'teacher_slug',
        $teacher_slug
    )->firstOrFail();


    // --------------------------------------------------
    // 2. Retrieve Student Session
    // --------------------------------------------------

    $studentData = session('student_exam');

    if (!$studentData) {
        return redirect()
            ->route('teacher.landing', $teacher_slug)
            ->withErrors([
                'exam_code' => 'Your examination session has expired.'
            ]);
    }

    if ((int) $studentData['teacher_id'] !== (int) $teacher->id) {

        session()->forget('student_exam');

        abort(403);
    }


    // --------------------------------------------------
    // 3. Retrieve Active Exam
    // --------------------------------------------------

    $exam = $teacher->exams()
        ->where('id', $studentData['exam_id'])
        ->where('is_active', true)
        ->first();

    if (!$exam) {

        session()->forget('student_exam');

        return redirect()
            ->route('teacher.landing', $teacher_slug)
            ->withErrors([
                'exam_code' => 'This examination is no longer active.'
            ]);
    }


    // --------------------------------------------------
    // 4. Check Examination Time
    // --------------------------------------------------

    if (now()->lt($exam->start_time) || now()->gt($exam->end_time)) {

        session()->forget('student_exam');

        return redirect()
            ->route('teacher.landing', $teacher_slug)
            ->withErrors([
                'exam_code' => 'The examination time has expired.'
            ]);
    }


    // --------------------------------------------------
    // 5. Check Duplicate Submission
    // --------------------------------------------------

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


    // --------------------------------------------------
    // 6. Validate Student Answers
    // --------------------------------------------------

    $validated = $request->validate([

        'answers' => [
            'nullable',
            'array'
        ],

        'answers.*' => [
            'nullable',
            'string',
            'max:20000'
        ],

    ]);

    $studentAnswers = $validated['answers'] ?? [];


    // --------------------------------------------------
    // 7. Retrieve Examination Questions
    // --------------------------------------------------

    $questions = $exam->questions()
        ->select([
            'id',
            'exam_id',
            'marks'
        ])
        ->orderBy('id')
        ->get();

    if ($questions->isEmpty()) {

        return redirect()
            ->route('teacher.landing', $teacher_slug)
            ->withErrors([
                'exam_code' => 'This examination has no questions.'
            ]);
    }


    // --------------------------------------------------
    // 8. Validate Submitted Question IDs
    // --------------------------------------------------

    $questionIds = $questions->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all();

    $submittedIds = array_map(
        'intval',
        array_keys($studentAnswers)
    );

    if (array_diff($submittedIds, $questionIds)) {

        abort(422, 'Invalid question submitted.');
    }


    // --------------------------------------------------
    // 9. Calculate Maximum Examination Marks
    // --------------------------------------------------

    $totalMarks = round(
        (float) $questions->sum('marks'),
        2
    );


    // --------------------------------------------------
    // 10. Save Submission and Student Answers
    // --------------------------------------------------

    try {

        $submission = DB::transaction(function () use (
            $exam,
            $teacher,
            $studentData,
            $questions,
            $studentAnswers,
            $totalMarks
        ) {

            // Lock exam record and verify it remains active.

            $lockedExam = Exam::where('id', $exam->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $lockedExam->teacher_id !== (int) $teacher->id ||
                !$lockedExam->is_active ||
                now()->lt($lockedExam->start_time) ||
                now()->gt($lockedExam->end_time)
            ) {

                throw new \RuntimeException(
                    'The examination is no longer available.'
                );
            }


            // Create submission.
            // No Python calculations are performed here.

            $submission = Submission::create([

                'exam_id' => $exam->id,

                'teacher_id' => $teacher->id,

                'student_name' => $studentData['student_name'],

                'student_roll' => $studentData['student_roll'],

                'total_marks' => $totalMarks,

                'obtained_marks' => 0,

                'submitted_at' => now(),

            ]);


            // Save every question's student answer.
            // match_percent and obtained_marks use database defaults.

            foreach ($questions as $question) {

                $studentAnswer = $studentAnswers[$question->id] ?? '';

                $submission->studentAnswers()->create([

                    'question_id' => $question->id,

                    'student_answer' => $studentAnswer,

                ]);

            }


            return $submission;

        });

    } catch (QueryException $e) {

        // SQLSTATE 23000 = integrity constraint violation.

        if (($e->errorInfo[0] ?? null) === '23000') {

            session()->forget('student_exam');

            return redirect()
                ->route('teacher.landing', $teacher_slug)
                ->withErrors([
                    'student_roll' => 'This student has already submitted this examination.'
                ]);
        }

        throw $e;
    }


    // --------------------------------------------------
    // 11. Clear Student Examination Session
    // --------------------------------------------------

    session()->forget('student_exam');


    // --------------------------------------------------
    // 12. Redirect After Successful Submission
    // --------------------------------------------------

    return redirect()
        ->route('student.exam.completed', $teacher_slug)
        ->with(
            'success',
            'Your examination has been submitted successfully.'
        );
}

    public function completed(string $teacher_slug)
{
    $teacher = User::where(
        'teacher_slug',
        $teacher_slug
    )->firstOrFail();

    return view('student.completed', compact('teacher'));
}
}
