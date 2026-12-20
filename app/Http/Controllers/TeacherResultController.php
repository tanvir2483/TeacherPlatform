<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Submission;
use App\Models\StudentAnswer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\Process\Process;

use Throwable;

class TeacherResultController extends Controller
{
    /**
     * Show all exams belonging to the logged-in teacher.
     */
    public function index()
    {
        $exams = auth()->user()
            ->exams()
            ->withCount('submissions')
            ->latest()
            ->paginate(10);

        return view('teacher.results.index', compact('exams'));
    }

    /**
     * Show all student submissions for one exam.
     */
    public function examResults($examId)
    {
        $exam = auth()->user()
            ->exams()
            ->findOrFail($examId);

        $submissions = $exam->submissions()
            ->latest('submitted_at')
            ->paginate(15);

        return view('teacher.results.exam', compact('exam', 'submissions'));
    }

    /**
     * Show one student's answers and grading form.
     */
    public function show($examId, $submissionId)
    {
        $exam = auth()->user()
            ->exams()
            ->findOrFail($examId);

        $submission = $exam->submissions()
            ->with('studentAnswers.question')
            ->findOrFail($submissionId);

        return view('teacher.results.show', compact('exam', 'submission'));
    }

    /**
     * Run local Python NLP and return suggested marks.
     * Nothing is saved to the database by this method.
     */



  
/**
 * Calculate word-based similarity using PHP.
 *
 * This version does not start Python, so it avoids the
 * Windows Python subprocess startup problem.
 *
 * It returns suggestions only. Nothing is saved here.
 */

public function autoGrade($examId, $submissionId)
{
    $exam = auth()->user()
        ->exams()
        ->findOrFail($examId);

    $submission = $exam->submissions()
        ->with('studentAnswers.question')
        ->findOrFail($submissionId);

    $answers = $submission->studentAnswers
        ->filter(fn ($answer) => $answer->question !== null)
        ->values();

    if ($answers->isEmpty()) {
        return response()->json([
            'message' => 'There are no student answers to grade.',
        ], 422);
    }

    $items = $answers->map(function ($answer) {
        return [
            'answer_id' => $answer->id,
            'question_id' => $answer->question_id,
            'teacher_answer' => $answer->question->teacher_answer ?? '',
            'student_answer' => $answer->student_answer ?? '',
            'maximum_marks' => (float) $answer->question->marks,
        ];
    })->all();

    return $this->streamGrading($items, false);
}


/**
 * Automatically grade every student submission for one exam
 * and save the suggested marks directly to the database.
 */


public function autoGradeAll($examId)
{
    $exam = auth()->user()
        ->exams()
        ->findOrFail($examId);

    $submissions = $exam->submissions()
        ->with('studentAnswers.question')
        ->get();

    if ($submissions->isEmpty()) {
        return redirect()
            ->route('exams.results', $exam->id)
            ->with('error', 'There are no student submissions to grade.');
    }

    $items = [];

    foreach ($submissions as $submission) {
        foreach ($submission->studentAnswers as $answer) {
            if (!$answer->question) {
                continue;
            }

            $items[] = [
                'answer_id' => $answer->id,
                'question_id' => $answer->question_id,
                'submission_id' => $submission->id,
                'teacher_answer' => $answer->question->teacher_answer ?? '',
                'student_answer' => $answer->student_answer ?? '',
                'maximum_marks' => (float) $answer->question->marks,
            ];
        }
    }

   

    return $this->streamGrading(
    $items,
    true,
    $submissions->pluck('id')->map(fn ($id) => (int) $id)->all()
);
}




/**
 * Stream Python grading progress directly to the browser.
 * If Python fails, calculate every answer using the PHP fallback.
 *
 * No database changes are made for individual Auto Grade suggestions.
 * Auto Grade All saves results only after all calculations succeed.
 */
private function streamGrading(
    array $items,
    bool $saveAll,
    array $submissionIds = []
)
{
    return response()->stream(function () use (
    $items,
    $saveAll,
    $submissionIds
) {

        @set_time_limit(0);
        ignore_user_abort(true);

        $send = function (array $data) {
            echo json_encode($data, JSON_UNESCAPED_UNICODE) . "\n";

            if (ob_get_level() > 0) {
                @ob_flush();
            }

            flush();
        };

        try {

        $total = count($items);
        $scores = [];
        $usedFallback = false;

        $send([
            'type' => 'progress',
            'completed' => 0,
            'total' => $total,
            'percent' => 0,
            'message' => 'Starting local Python model...',
        ]);

        try {
            $python = config('services.python.binary');
            $script = base_path('python/check_answer.py');

            if (!$python || !is_file($python)) {
                throw new \RuntimeException(
                    'Configured Python interpreter was not found: ' . $python
                );
            }

            if (!is_file($script)) {
                throw new \RuntimeException(
                    'Python grading script was not found.'
                );
            }

            $input = array_map(function ($item) {
                return [
                    'answer_id' => $item['answer_id'],
                    'question_id' => $item['question_id'],
                    'teacher_answer' => $item['teacher_answer'],
                    'student_answer' => $item['student_answer'],
                ];
            }, $items);

         // ==========================================
// PYTHON PROCESS ENVIRONMENT
// ==========================================

// Limit CPU and tokenizer threads on both Windows and Linux.
$pythonEnvironment = [
    // Numerical libraries.
    'OPENBLAS_NUM_THREADS' => '1',
    'OMP_NUM_THREADS' => '1',
    'MKL_NUM_THREADS' => '1',
    'NUMEXPR_NUM_THREADS' => '1',
    'VECLIB_MAXIMUM_THREADS' => '1',

    // Hugging Face tokenizer.
    'RAYON_NUM_THREADS' => '1',
    'TOKENIZERS_PARALLELISM' => 'false',

    // Use the existing local model without internet access.
    'HF_HUB_OFFLINE' => '1',
    'TRANSFORMERS_OFFLINE' => '1',
];

// Preserve Windows-specific environment variables.
// These are added only when running on Windows.
if (PHP_OS_FAMILY === 'Windows') {
    $pythonEnvironment['SystemRoot'] =
        getenv('SystemRoot') ?: 'C:\\Windows';

    $pythonEnvironment['WINDIR'] =
        getenv('WINDIR') ?: 'C:\\Windows';

    $pythonEnvironment['TEMP'] = sys_get_temp_dir();
    $pythonEnvironment['TMP'] = sys_get_temp_dir();
}

// Start Python with the configured environment.
$process = new Process(
    [$python, $script],
    base_path(),
    $pythonEnvironment
);

            $process->setInput(json_encode([
                'answers' => $input,
            ], JSON_UNESCAPED_UNICODE));

            $process->setTimeout(1800);

            $progressBuffer = '';
            $lastCompleted = 0;

            $process->run(function ($type, $buffer) use (
                &$progressBuffer,
                &$lastCompleted,
                $total,
                $send
            ) {
                if ($type !== Process::ERR) {
                    return;
                }

                $progressBuffer .= $buffer;

                if (preg_match_all(
                    '/PROGRESS:(\d+):(\d+)/',
                    $progressBuffer,
                    $matches,
                    PREG_SET_ORDER
                )) {
                    foreach ($matches as $match) {
                        $completed = (int) $match[1];

                        if ($completed <= $lastCompleted) {
                            continue;
                        }

                        $lastCompleted = $completed;

                        $send([
                            'type' => 'progress',
                            'completed' => $completed,
                            'total' => $total,
                            'percent' => (int) round(
                                ($completed / max(1, $total)) * 100
                            ),
                            'message' => 'Python is grading answers...',
                        ]);
                    }

                    // Prevent the buffer from growing indefinitely.
                    $progressBuffer = substr($progressBuffer, -1000);
                }
            });

            if (!$process->isSuccessful()) {
                throw new \RuntimeException(
                    trim($process->getErrorOutput()) ?: 'Python grading failed.'
                );
            }

            $pythonResult = json_decode(
                $process->getOutput(),
                true
            );

            if (
                !is_array($pythonResult) ||
                !isset($pythonResult['results']) ||
                !is_array($pythonResult['results']) ||
                count($pythonResult['results']) !== $total
            ) {
                throw new \RuntimeException(
                    'Python returned an incomplete or invalid result.'
                );
            }

            foreach ($pythonResult['results'] as $result) {
                if (
                    !isset($result['answer_id']) ||
                    !isset($result['match_percent'])
                ) {
                    throw new \RuntimeException(
                        'Python returned an invalid answer result.'
                    );
                }

                $answerId = (int) $result['answer_id'];
                $matchPercent = (float) $result['match_percent'];

                if (
                    !array_key_exists(
                        $answerId,
                        array_column($items, null, 'answer_id')
                    ) ||
                    !is_finite($matchPercent) ||
                    $matchPercent < 0 ||
                    $matchPercent > 100
                ) {
                    throw new \RuntimeException(
                        'Python returned an invalid similarity score.'
                    );
                }

                $scores[$answerId] = round($matchPercent, 2);
            }

            if (count($scores) !== $total) {
                throw new \RuntimeException(
                    'Python did not return a score for every answer.'
                );
            }

        } catch (Throwable $exception) {


 \Illuminate\Support\Facades\Log::error(
        'Python semantic grading failed; using PHP fallback.',
        [
            'message' => $exception->getMessage(),
            'exception' => get_class($exception),
        ]
    );




            // Discard every Python result and use PHP for the whole task.
            $scores = [];
            $usedFallback = true;

            $send([
                'type' => 'fallback',
                'message' => 'Python could not complete grading. Switching to PHP fallback...',
            ]);

            foreach ($items as $index => $item) {
                $scores[(int) $item['answer_id']] =
                    $this->calculateTextSimilarity(
                        $item['teacher_answer'],
                        $item['student_answer']
                    );

                $completed = $index + 1;

                $send([
                    'type' => 'progress',
                    'completed' => $completed,
                    'total' => $total,
                    'percent' => (int) round(
                        ($completed / max(1, $total)) * 100
                    ),
                    'message' => 'PHP fallback is grading answers...',
                ]);
            }
        }

        // Prepare all marks only after every similarity score is available.
        $suggestions = [];
        $submissionTotals = array_fill_keys($submissionIds, 0);

        foreach ($items as $item) {
            $answerId = (int) $item['answer_id'];
            $questionId = (int) $item['question_id'];

            $matchPercent = $scores[$answerId];
            $maximumMarks = (float) $item['maximum_marks'];

            $obtainedMarks = round(
                ($matchPercent / 100) * $maximumMarks,
                2
            );

            if ($saveAll) {
                $submissionId = (int) $item['submission_id'];

                if (!isset($submissionTotals[$submissionId])) {
                    $submissionTotals[$submissionId] = 0;
                }

                $submissionTotals[$submissionId] += $obtainedMarks;
            } else {
                $suggestions[$questionId] = [
                    'match_percent' => $matchPercent,
                    'obtained_marks' => $obtainedMarks,
                    'maximum_marks' => $maximumMarks,
                ];
            }
        }

        // Save bulk results together, after all answers have been graded.
        if ($saveAll) {
            try {
                DB::transaction(function () use (
                    $items,
                    $scores,
                    $submissionTotals
                ) {
                    foreach ($items as $item) {
                        $answerId = (int) $item['answer_id'];

                        StudentAnswer::where('id', $answerId)->update([
                            'match_percent' => $scores[$answerId],
                            'obtained_marks' => round(
                                ($scores[$answerId] / 100) *
                                (float) $item['maximum_marks'],
                                2
                            ),
                        ]);
                    }

                    foreach ($submissionTotals as $submissionId => $totalMarks) {
                        Submission::where('id', $submissionId)->update([
                            'obtained_marks' => round($totalMarks, 2),
                        ]);
                    }
                });

            } catch (Throwable $exception) {
                $send([
                    'type' => 'error',
                    'message' => 'Grading results could not be saved. No partial database update was committed.',
                ]);

                return;
            }

            $studentCount = count($submissionTotals);

            $send([
                'type' => 'complete',
                'mode' => 'all',
                'processed_students' => $studentCount,
                'processed_answers' => $total,
                'used_fallback' => $usedFallback,
                'message' => $usedFallback
                    ? 'Grading completed using PHP fallback.'
                    : 'Python semantic grading completed successfully.',
                'redirect_url' => route(
                    'exams.results',
                    request()->route('examId')
                ),
            ]);

        } else {
            $send([
                'type' => 'complete',
                'mode' => 'single',
                'suggestions' => $suggestions,
                'used_fallback' => $usedFallback,
                'message' => $usedFallback
                    ? 'Suggestions generated using PHP fallback.'
                    : 'Python semantic grading completed successfully.',
            ]);
        }

            } catch (Throwable $exception) {

        \Illuminate\Support\Facades\Log::error(
            'Unexpected error inside grading stream.',
            [
                'message' => $exception->getMessage(),
                'exception' => get_class($exception),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]
        );

        $send([
            'type' => 'error',
            'message' => 'An unexpected error occurred while processing grading. Check the Laravel log for details.',
        ]);
    }

    }, 200, [
        'Content-Type' => 'application/x-ndjson; charset=UTF-8',
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'X-Accel-Buffering' => 'no',
    ]);
}

/**
 * Calculate word-frequency cosine similarity.
 *
 * Returns a percentage between 0 and 100.
 * This is lexical similarity, not AI semantic similarity.
 */
private function calculateTextSimilarity($teacherAnswer, $studentAnswer)
{
    $teacherAnswer = trim((string) $teacherAnswer);
    $studentAnswer = trim((string) $studentAnswer);

    if ($teacherAnswer === '' || $studentAnswer === '') {
        return 0.0;
    }

    // Convert text to lowercase.
    if (function_exists('mb_strtolower')) {
        $teacherAnswer = mb_strtolower($teacherAnswer, 'UTF-8');
        $studentAnswer = mb_strtolower($studentAnswer, 'UTF-8');
    } else {
        $teacherAnswer = strtolower($teacherAnswer);
        $studentAnswer = strtolower($studentAnswer);
    }

    // Split text into Unicode words.
    $teacherWords = preg_split(
        '/[^\p{L}\p{N}]+/u',
        $teacherAnswer,
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    $studentWords = preg_split(
        '/[^\p{L}\p{N}]+/u',
        $studentAnswer,
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    if ($teacherWords === false || $studentWords === false) {
        return 0.0;
    }

    if (empty($teacherWords) || empty($studentWords)) {
        return 0.0;
    }

    // Build word-frequency vectors.
    $teacherVector = array_count_values($teacherWords);
    $studentVector = array_count_values($studentWords);

    // Calculate dot product.
    $dotProduct = 0;

    foreach ($teacherVector as $word => $frequency) {
        if (isset($studentVector[$word])) {
            $dotProduct += $frequency * $studentVector[$word];
        }
    }

    // Calculate vector magnitudes.
    $teacherMagnitude = 0;

    foreach ($teacherVector as $frequency) {
        $teacherMagnitude += $frequency * $frequency;
    }

    $studentMagnitude = 0;

    foreach ($studentVector as $frequency) {
        $studentMagnitude += $frequency * $frequency;
    }

    if ($teacherMagnitude == 0 || $studentMagnitude == 0) {
        return 0.0;
    }

    // Cosine similarity.
    $similarity = $dotProduct / (
        sqrt($teacherMagnitude) * sqrt($studentMagnitude)
    );

    $percentage = max(
        0,
        min(100, $similarity * 100)
    );

    return round($percentage, 2);
}




    

    /**
     * Save the teacher-reviewed final marks.
     */
    public function saveGrades(Request $request, $examId, $submissionId)
    {
        $exam = auth()->user()
            ->exams()
            ->findOrFail($examId);

        $submission = $exam->submissions()
            ->with('studentAnswers.question')
            ->findOrFail($submissionId);

        $validator = Validator::make($request->all(), [
            'marks' => ['required', 'array'],
            'marks.*' => ['required', 'numeric', 'min:0'],
            'match_percent' => ['nullable', 'array'],
            'match_percent.*' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $marks = $request->input('marks', []);
        $matchPercents = $request->input('match_percent', []);

        $answers = $submission->studentAnswers;

        // Make sure every saved student answer has a mark.
        if (count($marks) !== $answers->count()) {
            return back()->withErrors([
                'marks' => 'Please enter marks for every answer.',
            ])->withInput();
        }

        $totalObtainedMarks = 0;

        foreach ($answers as $answer) {
            $questionId = (string) $answer->question_id;

            if (!array_key_exists($questionId, $marks)) {
                return back()->withErrors([
                    'marks' => 'A mark is missing for one or more answers.',
                ])->withInput();
            }

            if (!$answer->question) {
                return back()->withErrors([
                    'marks' => 'A related question could not be found.',
                ])->withInput();
            }

            $enteredMarks = (float) $marks[$questionId];
            $maximumMarks = (float) $answer->question->marks;

            if ($enteredMarks > $maximumMarks) {
                return back()->withErrors([
                    'marks' => 'Marks cannot exceed the maximum marks of a question.',
                ])->withInput();
            }

            $totalObtainedMarks += $enteredMarks;
        }

        DB::transaction(function () use (
            $answers,
            $marks,
            $matchPercents,
            $submission,
            $totalObtainedMarks
        ) {
            foreach ($answers as $answer) {
                $questionId = (string) $answer->question_id;

                $answer->obtained_marks = (float) $marks[$questionId];

                if (array_key_exists($questionId, $matchPercents)) {
                    $answer->match_percent = $matchPercents[$questionId] === ''
                        ? 0
                        : (float) $matchPercents[$questionId];
                }

                $answer->save();
            }

            $submission->obtained_marks = round($totalObtainedMarks, 2);
            $submission->save();
        });

        return redirect()
            ->route('teacher.results.show', [$exam->id, $submission->id])
            ->with('success', 'Final marks have been saved successfully.');
    }

    /**
     * Download an individual student's result as PDF.
     */
  public function downloadPdf($examId, $submissionId)
{
    // Verify that this exam belongs to the logged-in teacher.
    $exam = auth()->user()
        ->exams()
        ->findOrFail($examId);

    // Verify that this submission belongs to this exam.
    $submission = $exam->submissions()
        ->with('studentAnswers.question')
        ->findOrFail($submissionId);

    // Generate PDF using the existing Blade template.
    $pdf = Pdf::loadView('teacher.results.pdf', [
        'exam' => $exam,
        'submission' => $submission,
    ]);

    $pdf->setPaper('A4', 'portrait');

    // Download the PDF.
    return $pdf->download(
        'result-' . $submission->student_roll . '.pdf'
    );
}


public function downloadCombinedPdf($examId)
{
    // Verify that this exam belongs to the logged-in teacher.
    $exam = auth()->user()
        ->exams()
        ->findOrFail($examId);

    // Get ALL submissions, not just the current pagination page.
    $submissions = $exam->submissions()
        ->orderBy('student_roll')
        ->get();

    if ($submissions->isEmpty()) {
        return redirect()
            ->route('exams.results', $exam->id)
            ->with('error', 'There are no student results to download.');
    }

    // Generate combined PDF.
    $pdf = Pdf::loadView('teacher.results.combined-pdf', [
        'exam' => $exam,
        'submissions' => $submissions,
    ]);

    $pdf->setPaper('A4', 'portrait');

    return $pdf->download(
        'combined-result-' . $exam->exam_code . '.pdf'
    );
}


}
