<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();

        // Only this teacher's exams

        $exams = $teacher->exams()
            ->withCount('questions')
            ->withCount('submissions')
            ->latest()
            ->get();

        $publicLink = url('/t/' . $teacher->teacher_slug);

        return view('dashboard', compact(
            'teacher',
            'exams',
            'publicLink'
        ));
    }
}
