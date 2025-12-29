<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\OnlineClassController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ResultDetailController;
use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\GeneralSettingController;

use App\Http\Controllers\AttendanceDetailController;
use App\Http\Controllers\RolesPresmissionController;
use App\Http\Controllers\DashboardController; // Admin
use App\Http\Controllers\Faculty\CourseController as FacultyCourseController;
use App\Http\Controllers\Faculty\LectureController as FacultyLectureController;
use App\Http\Controllers\Faculty\SettingController as FacultySettingController;
use App\Http\Controllers\Faculty\ScheduleController as FacultyScheduleController;
use App\Http\Controllers\Faculty\DashboardController as FacultyDashboardController;
use App\Http\Controllers\Faculty\AssignmentController as FacultyAssignmentController;
use App\Http\Controllers\Faculty\AttendanceController as FacultyAttendanceController;
use App\Http\Controllers\Faculty\DiscussionController as FacultyDiscussionController;
use App\Http\Controllers\Faculty\OnlineClassController as FacultyOnlineClassController;
use App\Http\Controllers\Faculty\AnnouncementController as FacultyAnnouncementController;
use App\Http\Controllers\Faculty\ResultDetailController as FacultyResultDetailController;
use App\Http\Controllers\Faculty\ResultReportController as FacultyResultReportController;
use App\Http\Controllers\Faculty\ResultManagmentController as FacultyResultManagmentController;
use App\Http\Controllers\Faculty\AttendanceReportController as FacultyAttendanceReportController;

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth.custom')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');


Route::get('/faculty', [FacultyController::class, 'index'])->name('faculty.index');
Route::post('/faculty/store', [FacultyController::class, 'store'])->name('faculty.store');
Route::post('/faculty/bulk-upload', [FacultyController::class, 'bulkUpload'])->name('faculty.bulk-upload');
Route::delete('/faculty/{id}', [FacultyController::class, 'destroy'])->name('faculty.destroy');
// Route::get('/faculty/show/{id}', [FacultyController::class, 'show'])->name('faculty.show');
Route::get('/faculty/edit/{id}', [FacultyController::class, 'edit'])->name('faculty.edit');
Route::put('/faculty/update/{id}', [FacultyController::class, 'update'])->name('faculty.update');
Route::get('faculty/show', function(){
    return view('frontend.admin.profile-detail');
})->name('faculty.show');


///student controller
Route::get('/students', [StudentController::class, 'index'])->name('studunt.index');
Route::post('/students/store', [StudentController::class, 'store'])->name('students.store');
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
Route::get('/get-departments-by-program', [StudentController::class, 'getDepartmentsByProgram'])->name('departments.by-program');



Route::get('/administration', [AdministratorController::class, 'index'])->name('administration.index');




Route::get('admin/course', [CourseController::class, 'index'])->name('course.index');
Route::post('/courses/store', [CourseController::class, 'store'])->name('courses.store');
Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');

////program module
Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
Route::post('/program', [ProgramController::class, 'store'])->name('program.store');
Route::get('/program/{id}/edit', [ProgramController::class, 'edit'])->name('program.edit');
Route::post('/program/{id}/update', [ProgramController::class, 'update'])->name('program.update');
Route::delete('/program/{id}/delete', [ProgramController::class, 'destroy'])->name('program.destroy');
Route::get('/program/search', [ProgramController::class, 'search'])->name('program.search');




// Batch route 
Route::get('admin/batch', [BatchController::class, 'index'])->name('batch.index');
Route::post('admin/batch', [BatchController::class, 'store'])->name('batch.store');
Route::get('/batch/{id}/edit', [BatchController::class, 'edit'])->name('batch.edit');
Route::put('/batch/{id}', [BatchController::class, 'update'])->name('batch.update');
Route::delete('/batch/{id}', [BatchController::class, 'destroy'])->name('batch.destroy');



Route::get('admin/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::post('/department/store', [DepartmentController::class, 'store'])->name('department.store');
Route::get('/department/{department}/edit', [DepartmentController::class, 'edit'])->name('department.edit');
Route::delete('/department/{department}', [DepartmentController::class, 'destroy'])->name('department.destroy');


//..Type Task
       Route::prefix('settings')->group(function () {
    Route::get('/', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/add-module', [SettingController::class, 'storeModule'])->name('settings.add-module');
    
    // Module Items Routes
    Route::post('/modules/{dropdownGroup}/store', [SettingController::class, 'storeModuleItem'])->name('settings-modules-group.store');
    Route::put('/modules/{dropdownGroup}/{dropdownGroupList}/update', [SettingController::class, 'updateModuleItem'])->name('settings-modules-group.update');
    Route::delete('/modules/{dropdownGroup}/{dropdownGroupList}/delete', [SettingController::class, 'destroyModuleItem'])->name('settings-modules-group.delete');
    
    // Expense Category Route (uses same storeModuleItem method)
    Route::post('/expense-category/{dropdownGroup}', [SettingController::class, 'storeModuleItem'])->name('settings.expense-category.store');
});



Route::get('/semesters', [SemesterController::class, 'index'])->name('semesters.index');
Route::post('/semesters', [SemesterController::class, 'store'])->name('semesters.store');
Route::get('/semesters/{id}/edit', [SemesterController::class, 'edit'])->name('semesters.edit');
Route::delete('/semesters/{id}', [SemesterController::class, 'destroy'])->name('semesters.destroy');


Route::get('admin/online-classes', [OnlineClassController::class, 'index'])->name('online-classes.index');
Route::post('/online-classes', [OnlineClassController::class, 'store'])->name('online-classes.store');
Route::get('/online-classes/{id}/edit', [OnlineClassController::class, 'edit'])->name('online-classes.edit');
Route::delete('/online-classes/{id}', [OnlineClassController::class, 'destroy'])->name('online-classes.destroy');


Route::get('/get-course-code/{courseId}', [OnlineClassController::class, 'getCourseCode'])->name('get-course-code');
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


/////////////////////////// Faculty Routes ////////////////////////////////
// Faculty Dashboard
Route::get('/faculty-dashboard', [FacultyDashboardController::class, 'index'])
    ->name('faculty-dashboard');

Route::get('/faculty-lecture', [LectureController::class, 'index'])->name('faculty-lecture');

Route::get('/faculty-assignments', [FacultyAssignmentController::class, 'index'])->name('faculty-assignments');

Route::get('/faculty-manage-courses', [CourseController::class, 'index'])->name('faculty-manage-courses');

Route::get('/faculty-online-classes', [OnlineClassController::class, 'index'])->name('faculty-online-classes');

Route::get('/faculty-schedule', [FacultyScheduleController::class, 'index'])
    ->name('faculty-schedule');

    Route::get('/faculty-forum', [FacultyDiscussionController::class, 'index'])->name('faculty-forum');

    Route::get('/faculty-student-attendane', [FacultyAttendanceController::class, 'index'])->name('faculty-student-attendane');

    Route::get('/faculty-result-management', [FacultyResultManagmentController::class, 'index'])
    ->name('faculty-result-management');

    Route::get('/faculty-result-reports', [FacultyResultReportController::class, 'index'])->name('faculty-result-reports');

    Route::get('/faculty-attendance-report', [FacultyAttendanceReportController::class, 'index'])->name('faculty-attendance-report');

    Route::get('/faculty-announcements', [FacultyAnnouncementController::class, 'index'])->name('faculty-announcements');

// Student Dashboard (temporary route)
Route::get('/student-dashboard', function() {
    return view('frontend.faculty.index');
})->name('student-dashboard');

// Permission Routes
Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');

// ROleController
Route::post('roles/store', [RoleController::class, 'store'])->name('roles.store');
Route::post('roles', [RoleController::class, 'store'])->name('roles.storage');
Route::post('roles/update-permissions', [RoleController::class, 'updatePermissions'])->name('roles.update-permissions');
Route::get('roles/{role}/permissions', [RolesPresmissionController::class, 'getRolePermissions'])->name('roles.permissions');
Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

// User Management Routes in RolesPermissionController
Route::post('users/store', [RolesPresmissionController::class, 'storeUser'])->name('users.store');
Route::get('users/{id}/edit', [RolesPresmissionController::class, 'editUser'])->name('users.edit');
Route::put('users/{id}', [RolesPresmissionController::class, 'updateUser'])->name('users.update');
Route::delete('users/{id}', [RolesPresmissionController::class, 'deleteUser'])->name('users.destroy');

    // Admin User Management Routes
    Route::get('admin-users', [AdminUserController::class, 'index'])->name('admin-users.index');
    // Route::post('admin-users', [AdminUserController::class, 'store'])->name('admin-users.store');
    // Route::delete('admin-users/{user}', [AdminUserController::class, 'destroy'])->name('admin-users.destroy');
    // Route::post('admin-users/{user}/assign-role', [AdminUserController::class, 'assignRole'])->name('admin-users.assign-role');
    // Route::post('admin-users/{user}/sync-permissions', [AdminUserController::class, 'syncPermissions'])->name('admin-users.sync-permissions');
});