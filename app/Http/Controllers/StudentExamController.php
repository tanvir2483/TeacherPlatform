<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Exam;
use App\Models\Submission;
use App\Models\StudentAnswer;

use Illuminate\Http\Request;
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
        // 7. Retrieve Questions and Correct Answers
        // --------------------------------------------------

        $questions = $exam->questions()
            ->select([
                'id',
                'exam_id',
                'question_text',
                'teacher_answer',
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


        // Reject answers submitted for another exam's questions.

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
        // 8. Prepare Python JSON Input
        // --------------------------------------------------

        $pythonAnswers = [];


        foreach ($questions as $question) {

            $studentAnswer = $studentAnswers[$question->id] ?? '';

            $pythonAnswers[] = [

                'question_id' => $question->id,

                'teacher_answer' => $question->teacher_answer,

                'student_answer' => $studentAnswer,

            ];
        }


        $payload = json_encode([

            'answers' => $pythonAnswers

        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);


        // --------------------------------------------------
        // 9. Execute Python Locally
        // --------------------------------------------------

        $pythonBinary = config('services.python.binary');

        $pythonScript = base_path('python/check_answer.py');


        if (!is_file($pythonBinary) || !is_file($pythonScript)) {

            Log::error('Python executable or NLP script not found.', [

                'python' => $pythonBinary,

                'script' => $pythonScript

            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'answers' => 'The answer checking system is unavailable. Please try again later.'
                ]);
        }


        try {

            $process = new Process([

                $pythonBinary,

                $pythonScript

            ]);


            // Allow additional time for the first model load.

            $process->setTimeout(300);


            // Send JSON through standard input.

            $process->setInput($payload);


            $process->run();


            if (!$process->isSuccessful()) {

                throw new \RuntimeException(
                    'Python execution failed: ' . $process->getErrorOutput()
                );
            }


            // Decode Python JSON response.

            $pythonResult = json_decode(
                $process->getOutput(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );


            if (
                !isset($pythonResult['results']) ||
                !is_array($pythonResult['results'])
            ) {

                throw new \RuntimeException(
                    'Invalid Python response format.'
                );
            }


        } catch (\Throwable $e) {

            Log::error('Local NLP checking failed.', [

                'message' => $e->getMessage(),

                'exam_id' => $exam->id,

                'teacher_id' => $teacher->id

            ]);


            // Do not save an incorrectly graded submission.

            return back()
                ->withInput()
                ->withErrors([
                    'answers' => 'Automatic answer checking failed. Your answers were not submitted. Please try again later.'
                ]);
        }


        // --------------------------------------------------
        // 10. Validate Python Results
        // --------------------------------------------------

        $resultsByQuestion = [];


        foreach ($pythonResult['results'] as $result) {

            if (
                !isset($result['question_id']) ||
                !array_key_exists('match_percent', $result)
            ) {

                throw new \RuntimeException(
                    'Incomplete Python grading result.'
                );
            }


            $questionId = (int) $result['question_id'];

            $matchPercent = $result['match_percent'];


            if (
                !in_array($questionId, $questionIds, true) ||
                !is_numeric($matchPercent) ||
                !is_finite((float) $matchPercent) ||
                (float) $matchPercent < 0 ||
                (float) $matchPercent > 100 ||
                isset($resultsByQuestion[$questionId])
            ) {

                throw new \RuntimeException(
                    'Invalid Python grading result.'
                );
            }


            $resultsByQuestion[$questionId] = round(
                (float) $matchPercent,
                2
            );
        }


        if (count($resultsByQuestion) !== count($questionIds)) {

            throw new \RuntimeException(
                'Python did not return results for every question.'
            );
        }


        // --------------------------------------------------
        // 11. Calculate Marks
        // --------------------------------------------------

        $gradedAnswers = [];

        $totalMarks = 0;

        $obtainedMarks = 0;


        foreach ($questions as $question) {

            $matchPercent = $resultsByQuestion[$question->id];


            $marks = (float) $question->marks;


            $earnedMarks = round(
                ($marks * $matchPercent) / 100,
                2
            );


            $totalMarks += $marks;

            $obtainedMarks += $earnedMarks;


            $gradedAnswers[] = [

                'question_id' => $question->id,

                'student_answer' => $studentAnswers[$question->id] ?? '',

                'match_percent' => $matchPercent,

                'obtained_marks' => $earnedMarks,

            ];
        }


        $totalMarks = round($totalMarks, 2);

        $obtainedMarks = round($obtainedMarks, 2);


        // --------------------------------------------------
        // 12. Save Submission and Answers Atomically
        // --------------------------------------------------

        try {

            $submission = DB::transaction(function () use (

                $exam,

                $teacher,

                $studentData,

                $gradedAnswers,

                $totalMarks,

                $obtainedMarks

            ) {

                // Lock exam record and verify it remains active.

                $lockedExam = Exam::where('id', $exam->id)
                    ->lockForUpdate()
                    ->firstOrFail();


                if (
                    $lockedExam->teacher_id !== $teacher->id ||
                    !$lockedExam->is_active ||
                    now()->lt($lockedExam->start_time) ||
                    now()->gt($lockedExam->end_time)
                ) {

                    throw new \RuntimeException(
                        'The examination is no longer available.'
                    );
                }


                // Database unique constraint prevents duplicates.

                $submission = Submission::create([

                    'exam_id' => $exam->id,

                    'teacher_id' => $teacher->id,

                    'student_name' => $studentData['student_name'],

                    'student_roll' => $studentData['student_roll'],

                    'total_marks' => $totalMarks,

                    'obtained_marks' => $obtainedMarks,

                    'submitted_at' => now(),

                ]);


                // Save individual question results.

                foreach ($gradedAnswers as $answer) {

                    $submission->studentAnswers()->create($answer);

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
        // 13. Clear Student Examination Session
        // --------------------------------------------------

        session()->forget('student_exam');


        // --------------------------------------------------
        // 14. Redirect After Successful Submission
        // --------------------------------------------------

        return redirect()
            ->route('student.exam.completed', $teacher_slug)
            ->with('success', 'Your examination has been submitted successfully.');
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
