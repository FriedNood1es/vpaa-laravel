<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Legacy HTML redirects
Route::get('/login.html', function () {
    return redirect()->route('login');
});
Route::get('/index.html', function () {
    return redirect()->route('dashboard');
});

Auth::routes();

Route::get('/home', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $academicYear = request('academic_year', '2025-2026');
    $semester = request('semester', '');
    $gradingPhase = request('grading_phase', 'midterm');
    return view('dashboard', compact('academicYear', 'semester', 'gradingPhase'));
})->middleware('auth')->name('dashboard');

// Excel Upload Routes
Route::prefix('upload-data')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\DataUploadController::class, 'index'])->name('upload.index');
    Route::post('/validate', [App\Http\Controllers\DataUploadController::class, 'validateExcel'])->name('upload.validate');
    Route::post('/apply', [App\Http\Controllers\DataUploadController::class, 'apply'])->name('upload.apply');
});

Route::get('/performance', function () {
    return view('performance');
})->middleware('auth')->name('performance');

Route::get('/course-analysis', [App\Http\Controllers\CourseAnalysisController::class, 'index'])->middleware('auth')->name('course-analysis');

// Course Analysis API Routes
Route::prefix('api/course-analysis')->middleware('auth')->group(function () {
    Route::post('/generate', [App\Http\Controllers\CourseAnalysisController::class, 'generate'])->name('course-analysis.generate');
    Route::post('/generate-all', [App\Http\Controllers\CourseAnalysisController::class, 'generateAll'])->name('course-analysis.generate-all');
    Route::get('/performance-data', [App\Http\Controllers\CourseAnalysisController::class, 'getPerformanceData'])->name('course-analysis.performance-data');
    Route::get('/aggregated-data', [App\Http\Controllers\CourseAnalysisController::class, 'getAggregatedData'])->name('course-analysis.aggregated-data');
    Route::get('/exam-stats', [App\Http\Controllers\CourseAnalysisController::class, 'getExamStats'])->name('course-analysis.exam-stats');
    Route::get('/teacher-performance', [App\Http\Controllers\CourseAnalysisController::class, 'getTeacherPerformance'])->name('course-analysis.teacher-performance');
    Route::get('/export', [App\Http\Controllers\CourseAnalysisController::class, 'export'])->name('course-analysis.export');
    Route::get('/show/{subjectCourseId}', [App\Http\Controllers\CourseAnalysisController::class, 'show'])->name('course-analysis.show');
});

Route::get('/faculty-analysis', function () {
    return view('faculty-analysis');
})->middleware('auth')->name('faculty-analysis');

Route::get('/reports', function () {
    return view('reports');
})->middleware('auth')->name('reports');

Route::get('/administration', function () {
    return view('administration');
})->middleware('auth')->name('administration');
