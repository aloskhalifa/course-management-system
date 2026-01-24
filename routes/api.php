<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\v1\Admin\RoleController;
use App\Http\Controllers\v1\Admin\StaffController;
use App\Http\Controllers\v1\Admin\CourseController;
use App\Http\Controllers\v1\Admin\FacultyController;
use App\Http\Controllers\v1\Student\StudentController;
use App\Http\Controllers\v1\Admin\DepartmentController;
use App\Http\Controllers\v1\Admin\PermissionController;
use App\Http\Controllers\v1\Admin\CourseStudentController;
use App\Http\Controllers\v1\Admin\StaffPassportController;
use App\Http\Controllers\v1\Admin\CourseLecturerController;
use App\Http\Controllers\v1\Admin\AcademicSessionController;
use App\Http\Controllers\v1\Student\StudentPassportController;
use App\Http\Controllers\v1\Admin\Auth\StaffAuthController;
use App\Http\Controllers\v1\Admin\DepartmentLevelCourseController;
use App\Http\Controllers\v1\Student\StudentAuth\StudentAuthController;

Route::prefix('v1')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('login', [StaffAuthController::class, 'login'])->middleware('throttle:5,1');
            Route::post('login/new-device', [StaffAuthController::class, 'loginNewDevice'])->middleware('throttle:5,1');
            Route::post('reset-password', [StaffAuthController::class, 'sendPasswordResetLink'])->middleware('throttle:5,1');
            Route::post('resend-password-link', [StaffAuthController::class, 'resendPasswordResetLink'])->middleware('throttle:5,1');
            Route::post('finish-password-reset', [StaffAuthController::class, 'finishPasswordReset'])->middleware('throttle:5,1');
        });
        
        Route::middleware(['auth:staff', 'security.log', 'trust.device'])->group(function () {
            Route::get('auth/profile', [StaffAuthController::class, 'authProfile']);
            Route::post('auth/logout', [StaffAuthController::class, 'logout']);
            Route::apiResource('roles', RoleController::class)->middleware('permission:manage roles');
            Route::apiResource('staff', StaffController::class); //->middleware('permission:manage staff');
            Route::post('staff-passport/{id}', [StaffPassportController::class, 'update']);
            Route::apiResource('student', StudentController::class)->middleware('permission:manage students');
            Route::apiResource('academic-session', AcademicSessionController::class)->middleware('permission:manage academic sessions');
            Route::apiResource('faculty', FacultyController::class)->middleware('permission:manage faculties');
            Route::apiResource('department', DepartmentController::class)->middleware('permission:manage departments');
            Route::apiResource('course', CourseController::class)->middleware('permission:manage courses');
            Route::apiResource('assign-level-course', DepartmentLevelCourseController::class)->middleware('permission:manage courses');
            Route::get('find-level-courses/{levelId}', [DepartmentLevelCourseController::class, 'findByLevelId']);
            Route::apiResource('assign-course-lecturer', CourseLecturerController::class)->middleware('permission:manage courses');
            Route::apiResource('course-registration', CourseStudentController::class);
            Route::get('course-registration/student/{studentId}', [CourseStudentController::class, 'fetchAllByStudent']);
            Route::get('course-registration/semester/{academicSemesterId}', [CourseStudentController::class, 'fetchAllByAcademicSemester']);
            Route::get('course-registration/course/{courseId}', [CourseStudentController::class, 'fetchAllByCourse']);
            Route::post('staff/{staffId}/direct-permissions', [PermissionController::class, 'assignDirectPermissions'])->middleware('permission:manage roles');
            Route::delete('staff/{staffId}/direct-permissions', [PermissionController::class, 'revokeDirectPermissions'])->middleware('permission:manage roles');
        });
    });

    Route::prefix('student')->group(function () {
        Route::post('login', [StudentAuthController::class, 'login']);
        Route::post('reset-password', [StudentAuthController::class, 'resetPassword']);
        Route::post('resend-token', [StudentAuthController::class, 'resendOtp']);
        Route::post('complete-password-reset', [StudentAuthController::class, 'finishResetPassword']);

        Route::middleware('auth:student')->group(function () {
            Route::get('profile', [StudentAuthController::class, 'authProfile']);
            Route::post('student-passport/{id}', [StudentPassportController::class, 'update']);
            Route::post('logout', [StudentAuthController::class, 'logout']);
            Route::post('register-course', [CourseStudentController::class, 'store']);
            Route::get('my-courses/{studentId}', [CourseStudentController::class, 'fetchAllByStudent']);
        });
    });
});
