<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\PublicExamController;
use App\Http\Controllers\StudentExamController;
use App\Http\Controllers\TeacherResultController;
use App\Http\Controllers\PublicSearchController;

Route::get('/', [PublicSearchController::class, 'index'])
    ->name('home');

Route::get('/search', [PublicSearchController::class, 'search'])
    ->name('public.search');

/*
|--------------------------------------------------------------------------
| Student Examination Routes
|--------------------------------------------------------------------------
*/

Route::get('/t/{teacher_slug}/completed', [
    StudentExamController::class,
    'completed'
])->name('student.exam.completed');

Route::get('/t/{teacher_slug}/exam', [
    StudentExamController::class,
    'show'
])->name('student.exam.show');


Route::post('/t/{teacher_slug}/exam/submit', [
    StudentExamController::class,
    'submit'
])->name('student.exam.submit');
/*
|--------------------------------------------------------------------------
| Public Teacher Examination Portal
|--------------------------------------------------------------------------
*/

Route::get('/t/{teacher_slug}', [
    PublicExamController::class,
    'landing'
])->name('teacher.landing');


Route::post('/t/{teacher_slug}/start', [
    PublicExamController::class,
    'start'
])->name('teacher.exam.start');


Route::get('/dashboard', [TeacherDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Teacher Exam Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {



Route::get('/teacher/results', [TeacherResultController::class, 'index'])
    ->name('teacher.results.index');

Route::get('/teacher/exams/{examId}/results', [TeacherResultController::class, 'examResults'])
    ->name('exams.results');

Route::get('/teacher/exams/{examId}/results/{submissionId}', [TeacherResultController::class, 'show'])
    ->name('teacher.results.show');

Route::get('/teacher/exams/{examId}/results/{submissionId}/pdf', [TeacherResultController::class, 'downloadPdf'])
    ->name('teacher.results.pdf');


    Route::get('/exams', [ExamController::class, 'index'])
        ->name('exams.index');

    Route::get('/exams/create', [ExamController::class, 'create'])
        ->name('exams.create');

    Route::post('/exams', [ExamController::class, 'store'])
        ->name('exams.store');

    Route::get('/exams/generate-code', [ExamController::class, 'generateCode'])
        ->name('exams.generate-code');

    Route::get('/exams/{exam}/edit', [ExamController::class, 'edit'])
        ->name('exams.edit');

    Route::put('/exams/{exam}', [ExamController::class, 'update'])
        ->name('exams.update');

    Route::delete('/exams/{exam}', [ExamController::class, 'destroy'])
        ->name('exams.destroy');

    Route::post('/exams/{exam}/toggle', [ExamController::class, 'toggleStatus'])
        ->name('exams.toggle');


    /*
    |--------------------------------------------------------------------------
    | Exam Questions
    |--------------------------------------------------------------------------
    */

    Route::prefix('/exams/{exam}/questions')
        ->name('exams.questions.')
        ->group(function () {

            Route::get('/', [QuestionController::class, 'index'])
                ->name('index');

            Route::get('/create', [QuestionController::class, 'create'])
                ->name('create');

            Route::post('/', [QuestionController::class, 'store'])
                ->name('store');

            Route::get('/{question}/edit', [QuestionController::class, 'edit'])
                ->name('edit');

            Route::put('/{question}', [QuestionController::class, 'update'])
                ->name('update');

            Route::delete('/{question}', [QuestionController::class, 'destroy'])
                ->name('destroy');

        });

});

require __DIR__.'/auth.php';
