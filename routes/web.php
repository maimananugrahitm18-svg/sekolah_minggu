<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ChildManagementController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\GameCategoryController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Child\ChildDashboardController;
use App\Http\Controllers\Child\ChildGameController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            'child' => redirect()->route('child.home'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showChildLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'loginChild'])->name('login.child.submit');

    Route::get('/staff/login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('/staff/login', [AuthController::class, 'loginStaff'])->name('staff.login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/media-asset/{media}', [MediaController::class, 'serve'])
    ->middleware('auth')
    ->name('media.serve');

// Mode Presentasi Videotron / TV (untuk Guru & Admin)
Route::middleware(['auth', 'role:admin,teacher'])
    ->prefix('presentation')
    ->name('presentation.')
    ->group(function () {
        Route::get('/', [PresentationController::class, 'index'])->name('index');
        Route::get('/{game}', [PresentationController::class, 'show'])->name('show');
    });

// Halaman Anak
Route::middleware(['auth', 'role:child'])
    ->prefix('child')
    ->name('child.')
    ->group(function () {
        Route::get('/home', [ChildDashboardController::class, 'home'])->name('home');
        Route::get('/games', [ChildDashboardController::class, 'games'])->name('games');
        Route::get('/leaderboard', [ChildDashboardController::class, 'leaderboard'])->name('leaderboard');
        Route::get('/progress', [ChildDashboardController::class, 'progress'])->name('progress');

        Route::get('/games/{game}/play', [ChildGameController::class, 'play'])->name('games.play');
        Route::post('/sessions/{session}/answer', [ChildGameController::class, 'submitAnswer'])->name('sessions.answer');
        Route::post('/sessions/{session}/complete', [ChildGameController::class, 'complete'])->name('sessions.complete');
        Route::get('/sessions/{session}/result', [ChildGameController::class, 'result'])->name('games.result');
    });

// Halaman Guru
Route::middleware(['auth', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/children', [TeacherDashboardController::class, 'children'])->name('children');
        Route::get('/children/{child}/progress', [TeacherDashboardController::class, 'childProgress'])->name('children.progress');
        Route::get('/results', [TeacherDashboardController::class, 'results'])->name('results');
        Route::get('/leaderboard', [TeacherDashboardController::class, 'leaderboard'])->name('leaderboard');

        Route::get('/games', [GameController::class, 'index'])->name('games.index');
        Route::post('/games', [GameController::class, 'store'])->name('games.store');
        Route::put('/games/{game}', [GameController::class, 'update'])->name('games.update');

        Route::get('/questions', [QuestionController::class, 'index'])->name('questions.index');
        Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
        Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');

        Route::get('/media', [MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
        Route::put('/media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
    });

// Halaman Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('teachers', TeacherController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('children', ChildManagementController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('classes', ClassController::class)->parameters(['classes' => 'schoolClass'])->only(['index', 'store', 'update', 'destroy']);
        Route::resource('categories', GameCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('games', GameController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('questions', QuestionController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('media', MediaController::class)->parameters(['media' => 'media'])->only(['index', 'store', 'update', 'destroy']);

        Route::get('/results', [ReportController::class, 'results'])->name('results');
        Route::get('/leaderboard', [ReportController::class, 'leaderboard'])->name('leaderboard');
        Route::get('/reports', [ReportController::class, 'reports'])->name('reports');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
        Route::get('/settings', [ReportController::class, 'settings'])->name('settings');
        Route::post('/settings', [ReportController::class, 'updateSettings'])->name('settings.update');
    });
