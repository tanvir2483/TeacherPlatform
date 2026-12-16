<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class PublicDirectoryController extends Controller
{
    /**
     * Show all registered teachers with their exam counts.
     */
    public function teachers()
    {
        $teachers = User::query()
            ->select('id', 'name', 'teacher_slug')
            ->withCount('exams')
            ->orderBy('name')
            ->paginate(20);

        return view('public.teachers', compact('teachers'));
    }

    /**
     * Show all examinations belonging to one teacher.
     */
    public function teacherExams($teacher_slug)
    {
        $teacher = User::where('teacher_slug', $teacher_slug)
            ->firstOrFail();

        $exams = DB::table('exams')
            ->where('teacher_id', $teacher->id)
            ->orderByDesc('id')
            ->paginate(15);

        return view(
            'public.teacher-exams',
            compact('teacher', 'exams')
        );
    }

    /**
     * Show all examinations with teacher information.
     */
    public function exams()
    {
        $exams = DB::table('exams')
            ->join('users', 'exams.teacher_id', '=', 'users.id')
            ->select(
                'exams.id',
                'exams.exam_name',
                'exams.batch_name',
                'exams.exam_code',
                'exams.is_active',
                'users.name as teacher_name',
                'users.teacher_slug'
            )
            ->orderByDesc('exams.id')
            ->paginate(20);

        return view('public.exams', compact('exams'));
    }
}
