<?php

use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceDetailController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\OnlineClassController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\ResultDetailController;
use App\Http\Controllers\RolesPresmissionController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');


Route::get('/faculty', [FacultyController::class, 'index'])->name('faculty.index');

///student controller
Route::get('/students', [StudentController::class, 'index'])->name('studunt.index');

Route::get('/administration', [AdministratorController::class, 'index'])->name('administration.index');




Route::get('/course', [CourseController::class, 'index'])->name('course.index');

Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
Route::get('/batch', [BatchController::class, 'index'])->name('batch.index');
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::get('/semesters', [SemesterController::class, 'index'])->name('semesters.index');
Route::get('/online-classes', [OnlineClassController::class, 'index'])->name('online-classes.index');
Route::get('/lecture', [LectureController::class, 'index'])->name('lecture.index');
Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
Route::get('/admin-forum2', [DiscussionController::class, 'index'])->name('admin-forum2.index');
Route::get('/mark-student-attendance', [AttendanceController::class, 'index'])->name('mark-student-attendance.index');
Route::get('/result-management', [ResultController::class, 'index'])->name('result-management.index');
Route::get('/result-reports', [ResultDetailController::class, 'index'])->name('result-reports.index');
Route::get('/attendance-reports', [AttendanceDetailController::class, 'index'])->name('attendance-reports.index');
Route::get('/general-setting', [SettingController::class, 'index'])->name('general-setting.index');
Route::get('/roles-permissions', [RolesPresmissionController::class, 'index'])->name('roles-permissions.index');
Route::get('/notifications-and-Announcements', [AnnouncementController::class, 'index'])->name('notifications-and-Announcements.index');
