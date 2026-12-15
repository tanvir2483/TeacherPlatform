<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Questions
    |--------------------------------------------------------------------------
    */

    public function index(Exam $exam)
    {
        $this->authorizeExam($exam);

        $questions = $exam->questions()
            ->latest()
            ->get();

        return view('questions.index', compact(
            'exam',
            'questions'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Show Add Question Form
    |--------------------------------------------------------------------------
    */

    public function create(Exam $exam)
    {
        $this->authorizeExam($exam);

        return view('questions.create', compact('exam'));
    }


    /*
    |--------------------------------------------------------------------------
    | Store Question
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, Exam $exam)
    {
        $this->authorizeExam($exam);

        $validated = $request->validate([

            'question_text' => ['required', 'string'],

            'teacher_answer' => ['required', 'string'],

            'marks' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],

        ]);

        $exam->questions()->create($validated);

        return redirect()
            ->route('exams.questions.index', $exam->id)
            ->with('success', 'Question added successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Show Edit Question Form
    |--------------------------------------------------------------------------
    */

    public function edit(Exam $exam, Question $question)
    {
        $this->authorizeQuestion($exam, $question);

        

        return view('questions.edit', compact(
            'exam',
            'question'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Update Question
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Exam $exam,
        Question $question
    ) {
        $this->authorizeQuestion($exam, $question);

        if ($exam->submissions()->exists()) {

    return back()->withErrors([
        'question' => 'Questions cannot be edited after students have submitted this examination.'
    ]);

}

        $validated = $request->validate([

            'question_text' => ['required', 'string'],

            'teacher_answer' => ['required', 'string'],

            'marks' => ['required', 'numeric', 'min:0.01', 'max:999999.99'],

        ]);

        $question->update($validated);

        return redirect()
            ->route('exams.questions.index', $exam->id)
            ->with('success', 'Question updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Question
    |--------------------------------------------------------------------------
    */

    public function destroy(Exam $exam, Question $question)
    {
        $this->authorizeQuestion($exam, $question);

        if ($exam->submissions()->exists()) {

    return back()->withErrors([
        'question' => 'Questions cannot be deleted after students have submitted this examination.'
    ]);

}

        $question->delete();

        return back()->with('success', 'Question deleted successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Ownership Verification
    |--------------------------------------------------------------------------
    */

    private function authorizeExam(Exam $exam): void
    {
        abort_unless(
            $exam->teacher_id === auth()->id(),
            403
        );
    }

    private function authorizeQuestion(
        Exam $exam,
        Question $question
    ): void {

        $this->authorizeExam($exam);

        abort_unless(
            $question->exam_id === $exam->id,
            404
        );
    }
}
