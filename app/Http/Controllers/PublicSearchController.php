<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicSearchController extends Controller
{
    /**
     * Display the public student landing page.
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Search teachers by name and active exams by exam code.
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $term = trim($request->input('q', ''));

        if ($term === '') {
            return response()->json([
                'teachers' => [],
                'exams' => [],
            ]);
        }

        $keyword = '%' . $term . '%';

        // Find matching teachers.
        $teachers = User::query()
            ->where('name', 'LIKE', $keyword)
            ->orderBy('name')
            ->get(['id', 'name', 'teacher_slug']);

        // Find active examinations belonging to those teachers.
        $teacherIds = $teachers->pluck('id');

        $teacherExams = collect();

        if ($teacherIds->isNotEmpty()) {
            $teacherExams = DB::table('exams')
                ->whereIn('teacher_id', $teacherIds)
                ->where('is_active', true)
                ->orderBy('exam_name')
                ->get([
                    'teacher_id',
                    'exam_name',
                    'batch_name',
                    'exam_code',
                ])
                ->groupBy('teacher_id');
        }

        $teacherResults = $teachers->map(function ($teacher) use ($teacherExams) {

            $exams = $teacherExams
                ->get($teacher->id, collect())
                ->map(function ($exam) {
                    return [
                        'exam_name' => $exam->exam_name,
                        'batch_name' => $exam->batch_name,
                        'exam_code' => $exam->exam_code,
                    ];
                })
                ->values();

            return [
                'name' => $teacher->name,
                'url' => route('teacher.landing', [
                    'teacher_slug' => $teacher->teacher_slug,
                ]),
                'exams' => $exams,
            ];
        })->values();

        // Find active exams by exam code.
        // Join users to get the teacher's public information.
        $examResults = DB::table('exams')
            ->join('users', 'exams.teacher_id', '=', 'users.id')
            ->where('exams.is_active', true)
            ->where('exams.exam_code', 'LIKE', $keyword)
            ->orderBy('exams.exam_name')
            ->get([
                'exams.exam_name',
                'exams.batch_name',
                'exams.exam_code',
                'users.name as teacher_name',
                'users.teacher_slug',
            ])
            ->map(function ($exam) {
                return [
                    'exam_name' => $exam->exam_name,
                    'batch_name' => $exam->batch_name,
                    'exam_code' => $exam->exam_code,
                    'teacher_name' => $exam->teacher_name,
                    'url' => route('teacher.landing', [
                        'teacher_slug' => $exam->teacher_slug,
                    ]),
                ];
            })
            ->values();

        return response()->json([
            'teachers' => $teacherResults,
            'exams' => $examResults,
        ]);
    }
}
