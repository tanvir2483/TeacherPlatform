<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Submission;
use Barryvdh\DomPDF\Facade\Pdf;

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
        // Only allow the logged-in teacher to access their own exam.
        $exam = auth()->user()
            ->exams()
            ->findOrFail($examId);

        $submissions = $exam->submissions()
            ->latest('submitted_at')
            ->paginate(15);

        return view(
            'teacher.results.exam',
            compact('exam', 'submissions')
        );
    }

    /**
     * Show one student's detailed result.
     */
    public function show($examId, $submissionId)
    {
        // Verify that this exam belongs to the logged-in teacher.
        $exam = auth()->user()
            ->exams()
            ->findOrFail($examId);

        // Verify that this submission belongs to that exam.
        $submission = $exam->submissions()
            ->with('studentAnswers.question')
            ->findOrFail($submissionId);

        return view(
            'teacher.results.show',
            compact('exam', 'submission')
        );
    }


/**
 * Download an individual student's result as PDF.
 */
public function downloadPdf($examId, $submissionId)
{
    // Verify that the exam belongs to the logged-in teacher.
    $exam = auth()->user()
        ->exams()
        ->findOrFail($examId);

    // Verify that the submission belongs to this exam.
    $submission = $exam->submissions()
        ->with('studentAnswers.question')
        ->findOrFail($submissionId);

    $pdf = Pdf::loadView(
        'teacher.results.pdf',
        compact('exam', 'submission')
    );

    $pdf->setPaper('a4', 'portrait');

    $filename = 'result-' . $submission->student_roll . '.pdf';

    return $pdf->download($filename);
}

}
