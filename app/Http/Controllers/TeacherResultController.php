<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Submission;
use App\Models\StudentAnswer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
// use Symfony\Component\Process\Process;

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
    // Confirm that this exam belongs to the logged-in teacher.
    $exam = auth()->user()
        ->exams()
        ->findOrFail($examId);

    // Confirm that this submission belongs to this exam.
    $submission = $exam->submissions()
        ->with('studentAnswers.question')
        ->findOrFail($submissionId);

    $answers = $submission->studentAnswers;

    if ($answers->isEmpty()) {
        return response()->json([
            'message' => 'There are no student answers to grade.',
        ], 422);
    }

    $suggestions = [];

    foreach ($answers as $answer) {

        if (!$answer->question) {
            continue;
        }

        $teacherAnswer = $answer->question->teacher_answer ?? '';
        $studentAnswer = $answer->student_answer ?? '';

        // Calculate similarity using PHP instead of Python.
        $matchPercent = $this->calculateTextSimilarity(
            $teacherAnswer,
            $studentAnswer
        );

        $maximumMarks = (float) $answer->question->marks;

        $suggestedMarks = round(
            ($matchPercent / 100) * $maximumMarks,
            2
        );

        $suggestions[$answer->question_id] = [
            'match_percent' => $matchPercent,
            'obtained_marks' => $suggestedMarks,
            'maximum_marks' => $maximumMarks,
        ];
    }

    return response()->json([
        'message' => 'Automatic text similarity calculation completed. Review the suggested marks before saving.',
        'suggestions' => $suggestions,
    ]);
}



/**
 * Automatically grade every student submission for one exam
 * and save the suggested marks directly to the database.
 */
public function autoGradeAll($examId)
{
    // Verify that the exam belongs to the logged-in teacher.
    $exam = auth()->user()
        ->exams()
        ->findOrFail($examId);

    // Retrieve ALL submissions, not just the current pagination page.
    $submissions = $exam->submissions()
        ->with('studentAnswers.question')
        ->get();

    if ($submissions->isEmpty()) {
        return redirect()
            ->route('exams.results', $exam->id)
            ->with('error', 'There are no student submissions to grade.');
    }

    $processedStudents = 0;
    $processedAnswers = 0;

    // Save all marks together. If an error occurs, the transaction rolls back.
    DB::transaction(function () use (
        $submissions,
        &$processedStudents,
        &$processedAnswers
    ) {
        foreach ($submissions as $submission) {

            $totalObtainedMarks = 0;

            foreach ($submission->studentAnswers as $answer) {

                // Skip answers whose related question no longer exists.
                if (!$answer->question) {
                    continue;
                }

                $teacherAnswer = $answer->question->teacher_answer ?? '';
                $studentAnswer = $answer->student_answer ?? '';

                // Calculate similarity using the existing PHP helper.
                $matchPercent = $this->calculateTextSimilarity(
                    $teacherAnswer,
                    $studentAnswer
                );

                $maximumMarks = (float) $answer->question->marks;

                $suggestedMarks = round(
                    ($matchPercent / 100) * $maximumMarks,
                    2
                );

                // Save the suggested marks and similarity percentage.
                $answer->match_percent = $matchPercent;
                $answer->obtained_marks = $suggestedMarks;
                $answer->save();

                $totalObtainedMarks += $suggestedMarks;

                $processedAnswers++;
            }

            // Update this student's total obtained marks.
            $submission->obtained_marks = round(
                $totalObtainedMarks,
                2
            );

            $submission->save();

            $processedStudents++;
        }
    });

    return redirect()
        ->route('exams.results', $exam->id)
        ->with(
            'success',
            "Auto grading completed! {$processedStudents} students and {$processedAnswers} answers processed. You can now review or edit individual marks."
        );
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
