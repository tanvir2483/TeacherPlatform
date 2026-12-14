<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Display Teacher Exams
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $exams = auth()->user()
            ->exams()
            ->withCount(['questions', 'submissions'])
            ->latest()
            ->get();

        return view('exams.index', compact('exams'));
    }


    /*
    |--------------------------------------------------------------------------
    | Show Exam Creation Form
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('exams.create');
    }


    /*
    |--------------------------------------------------------------------------
    | Store New Exam
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $teacher = auth()->user();

        $validated = $request->validate([

            'exam_name' => ['required', 'string', 'max:255'],

            'batch_name' => ['required', 'string', 'max:255'],

            'exam_code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('exams', 'exam_code')
                    ->where('teacher_id', $teacher->id)
            ],

            'start_time' => ['required', 'date'],

            'end_time' => [
                'required',
                'date',
                'after:start_time'
            ],

        ]);

        $exam = $teacher->exams()->create($validated);

        return redirect()
            ->route('exams.questions.index', $exam->id)
            ->with('success', 'Exam saved successfully. Now add your questions.');
    }


    /*
    |--------------------------------------------------------------------------
    | Show Edit Exam Form
    |--------------------------------------------------------------------------
    */

    public function edit(Exam $exam)
    {
        $this->authorizeTeacher($exam);

        return view('exams.edit', compact('exam'));
    }


    /*
    |--------------------------------------------------------------------------
    | Update Exam
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Exam $exam)
    {
        $this->authorizeTeacher($exam);

        $teacher = auth()->user();

        $validated = $request->validate([

            'exam_name' => ['required', 'string', 'max:255'],

            'batch_name' => ['required', 'string', 'max:255'],

            'exam_code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('exams', 'exam_code')
                    ->where('teacher_id', $teacher->id)
                    ->ignore($exam->id)
            ],

            'start_time' => ['required', 'date'],

            'end_time' => [
                'required',
                'date',
                'after:start_time'
            ],

        ]);

        $exam->update($validated);

        return redirect()
            ->route('exams.index')
            ->with('success', 'Exam updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Exam
    |--------------------------------------------------------------------------
    */

    public function destroy(Exam $exam)
    {
        $this->authorizeTeacher($exam);

        $exam->delete();

        return redirect()
            ->route('exams.index')
            ->with('success', 'Exam deleted successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Activate / Deactivate Exam
    |--------------------------------------------------------------------------
    */

    public function toggleStatus(Exam $exam)
    {
        $this->authorizeTeacher($exam);

        DB::transaction(function () use ($exam) {

            // Lock this teacher's exam records during the switch.

            $teacherExams = auth()->user()
                ->exams()
                ->lockForUpdate();

            if ($exam->is_active) {

                // Turn OFF selected exam.

                $exam->update([
                    'is_active' => false
                ]);

            } else {

                // Turn OFF all exams belonging to this teacher.

                $teacherExams->update([
                    'is_active' => false
                ]);

                // Turn ON selected exam.

                $exam->update([
                    'is_active' => true
                ]);
            }

        });

        return back()->with(
            'success',
            $exam->fresh()->is_active
                ? 'Exam activated successfully.'
                : 'Exam deactivated successfully.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Teacher Ownership Verification
    |--------------------------------------------------------------------------
    */

    private function authorizeTeacher(Exam $exam): void
    {
        abort_unless(
            $exam->teacher_id === auth()->id(),
            403,
            'You are not authorized to access this exam.'
        );
    }

    public function generateCode()
{
    $teacher = auth()->user();

    do {

        $code = strtoupper(
            substr(
                preg_replace('/[^A-Za-z0-9]/', '', 'EXAM'),
                0,
                4
            )
        ) . '-' . random_int(10000, 99999);

    } while (
        $teacher->exams()
            ->where('exam_code', $code)
            ->exists()
    );

    return response()->json([
        'exam_code' => $code
    ]);
}
}
