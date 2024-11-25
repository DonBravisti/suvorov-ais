<?php

use App\Http\Controllers\SectionAnalyticsController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SectionScheduleController;
use App\Http\Controllers\SectionStudentController;
use App\Http\Controllers\SectionTypeController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('auth.basic')->group(function () {
    Route::get('/', function () {
        return redirect()->route('section-schedule.index');
    });

    Route::delete('section/{section}/students/{student}/withdraw', [SectionStudentController::class, 'withdraw'])
        ->name('section-student.withdraw');

    Route::resource('sections', SectionController::class);

    Route::resource('section-students', SectionStudentController::class);

    Route::resource('students', StudentController::class);
    Route::get('students/{student}/load', [StudentController::class, 'load'])->name('students.load');


    Route::get('section-schedule/missing', [SectionScheduleController::class, 'sectionsWithoutSchedule'])
        ->name('section-schedule.missing');
    Route::get('/section-schedule/create/{section?}', [SectionScheduleController::class, 'create'])->name('section-schedule.create');
    Route::resource('section-schedule', SectionScheduleController::class)->except(['create']);

    Route::get('/section-analytics', [SectionAnalyticsController::class, 'index'])->name('section-analytics.index');
});
