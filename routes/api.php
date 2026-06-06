<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{AuthController, PublicController, PpdbController, AcademicController, ElearningController, CmsController, DashboardController, AdminController};

/*
|--------------------------------------------------------------------------
| API Routes - School Management System
|--------------------------------------------------------------------------
| Base: /api/v1
*/

Route::prefix('v1')->group(function () {

    // ═══════════════════════════════════════════════════════
    // AUTH (Public)
    // ═══════════════════════════════════════════════════════
    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);
        Route::post('login/nisn', [AuthController::class, 'loginNisn']);
    });

    // ═══════════════════════════════════════════════════════
    // PUBLIC ENDPOINTS (No Auth)
    // ═══════════════════════════════════════════════════════
    Route::prefix('public')->group(function () {
        Route::get('settings', [PublicController::class, 'settings']);
        Route::get('pages', [PublicController::class, 'pages']);
        Route::get('pages/{slug}', [PublicController::class, 'pageDetail']);
        Route::get('posts', [PublicController::class, 'posts']);
        Route::get('posts/{slug}', [PublicController::class, 'postDetail']);
        Route::get('agendas', [PublicController::class, 'agendas']);
        Route::get('galleries', [PublicController::class, 'galleries']);
        Route::get('galleries/{slug}', [PublicController::class, 'galleryDetail']);
        Route::get('achievements', [PublicController::class, 'achievements']);
        Route::get('facilities', [PublicController::class, 'facilities']);
        Route::get('extracurriculars', [PublicController::class, 'extracurriculars']);
        Route::get('teachers', [PublicController::class, 'teachers']);
        Route::get('downloads', [PublicController::class, 'downloads']);
        Route::get('announcements', [PublicController::class, 'announcements']);
        Route::get('search', [PublicController::class, 'search']);

        // PPDB Public
        Route::get('ppdb/info', [PpdbController::class, 'info']);

        // Alumni Tracer Study (public submission)
        Route::post('alumni/submit', function (Illuminate\Http\Request $request) {
            $data = $request->validate([
                'name' => 'required|string', 'nisn' => 'nullable|string',
                'graduation_year' => 'required|integer', 'class_name' => 'nullable|string',
                'current_education' => 'nullable|string', 'current_workplace' => 'nullable|string',
                'phone' => 'nullable|string', 'email' => 'nullable|email',
                'address' => 'nullable|string', 'testimonial' => 'nullable|string',
            ]);
            $alumni = \App\Models\Alumni::create($data);
            return response()->json(['success' => true, 'data' => $alumni, 'message' => 'Terima kasih telah mengisi tracer study'], 201);
        });
    });

    // ═══════════════════════════════════════════════════════
    // AUTHENTICATED ROUTES (Sanctum)
    // ═══════════════════════════════════════════════════════
    Route::middleware('auth:sanctum')->group(function () {

        // ─── Auth Profile ───
        Route::prefix('auth')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::put('password', [AuthController::class, 'changePassword']);
        });

        // ─── Notifications ───
        Route::get('notifications', [CmsController::class, 'notifications']);
        Route::put('notifications/{notification}/read', [CmsController::class, 'markRead']);
        Route::put('notifications/read-all', [CmsController::class, 'markAllRead']);

        // ─── PPDB ───
        Route::prefix('ppdb')->group(function () {
            Route::post('submit', [PpdbController::class, 'submit']);
            Route::post('documents', [PpdbController::class, 'uploadDocuments']);
            Route::get('status', [PpdbController::class, 'status']);
        });

        // ─── Dashboards ───
        Route::prefix('dashboard')->group(function () {
            Route::get('admin', [DashboardController::class, 'admin'])->middleware('role:super_admin,admin');
            Route::get('teacher', [DashboardController::class, 'teacher'])->middleware('role:teacher,homeroom');
            Route::get('student', [DashboardController::class, 'student'])->middleware('role:student');
            Route::get('parent', [DashboardController::class, 'parent'])->middleware('role:parent');
        });

        // ─── Academic (Admin routes) ───
        Route::middleware('role:super_admin,admin')->group(function () {
            // Academic Years
            Route::get('academic-years', [AcademicController::class, 'academicYears']);
            Route::post('academic-years', [AcademicController::class, 'storeAcademicYear']);
            Route::put('academic-years/{academicYear}', [AcademicController::class, 'updateAcademicYear']);
            Route::put('academic-years/{academicYear}/activate', [AcademicController::class, 'activateAcademicYear']);

            // Semesters
            Route::post('semesters', [AcademicController::class, 'storeSemester']);

            // Classes
            Route::post('classes', [AcademicController::class, 'storeClass']);
            Route::put('classes/{class}', [AcademicController::class, 'updateClass']);

            // Subjects
            Route::post('subjects', [AcademicController::class, 'storeSubject']);
            Route::put('subjects/{subject}', [AcademicController::class, 'updateSubject']);

            // Schedules (admin create/update/delete)
            Route::post('schedules', [AcademicController::class, 'storeSchedule']);
            Route::put('schedules/{schedule}', [AcademicController::class, 'updateSchedule']);
            Route::delete('schedules/{schedule}', [AcademicController::class, 'destroySchedule']);

            // PPDB Admin
            Route::get('ppdb/registrations', [PpdbController::class, 'index']);
            Route::put('ppdb/registrations/{registration}/verify', [PpdbController::class, 'verify']);
            Route::get('ppdb/export', [PpdbController::class, 'export']);
        });

        // ─── Shared Academic Read routes ───
        Route::middleware('role:super_admin,admin,teacher,homeroom')->group(function () {
            Route::get('classes', [AcademicController::class, 'classes']);
            Route::get('classes/{class}/students', [AcademicController::class, 'classStudents']);
            Route::get('subjects', [AcademicController::class, 'subjects']);
        });

        // ─── Schedules (read - all auth users) ───
        Route::get('schedules', [AcademicController::class, 'schedules']);
        Route::get('schedules/today', [AcademicController::class, 'todaySchedule']);

        // ─── Grades ───
        Route::middleware('role:teacher,homeroom')->group(function () {
            Route::post('grades', [AcademicController::class, 'storeGrade']);
            Route::post('grades/batch', [AcademicController::class, 'batchGrades']);
        });
        Route::get('grades', [AcademicController::class, 'grades'])->middleware('role:super_admin,admin,teacher,homeroom,student,parent');
        Route::get('grades/recap/{student}', [AcademicController::class, 'gradeRecap'])->middleware('role:super_admin,admin,teacher,homeroom,student,parent');

        // ─── Attendance ───
        Route::middleware('role:teacher,homeroom,admin,super_admin')->group(function () {
            Route::get('attendances', [AcademicController::class, 'attendances']);
            Route::post('attendances', [AcademicController::class, 'storeAttendance']);
            Route::post('attendances/batch', [AcademicController::class, 'batchAttendance']);
            Route::get('attendances/summary/{student}', [AcademicController::class, 'attendanceSummary']);
        });
        Route::post('attendances/qr-checkin', [AcademicController::class, 'qrCheckIn'])->middleware('role:student');
        Route::get('attendances/my', [AcademicController::class, 'myAttendance'])->middleware('role:student');

        // ─── Report Cards ───
        Route::middleware('role:super_admin,admin,teacher,homeroom')->group(function () {
            Route::get('report-cards', [AcademicController::class, 'reportCards']);
            Route::post('report-cards/generate', [AcademicController::class, 'generateReportCards']);
        });
        Route::get('report-cards/{reportCard}', [AcademicController::class, 'showReportCard'])->middleware('role:super_admin,admin,teacher,homeroom,student,parent');
        Route::get('report-cards/{reportCard}/pdf', [AcademicController::class, 'reportCardPdf'])->middleware('role:super_admin,admin,teacher,homeroom,student,parent');

        // ─── E-Learning: Materials ───
        Route::get('materials', [ElearningController::class, 'materials'])->middleware('role:teacher,homeroom,student');
        Route::middleware('role:teacher,homeroom')->group(function () {
            Route::post('materials', [ElearningController::class, 'storeMaterial']);
            Route::put('materials/{material}', [ElearningController::class, 'updateMaterial']);
            Route::delete('materials/{material}', [ElearningController::class, 'destroyMaterial']);
        });

        // ─── E-Learning: Assignments ───
        Route::get('assignments', [ElearningController::class, 'assignments'])->middleware('role:teacher,homeroom,student');
        Route::get('assignments/{assignment}', [ElearningController::class, 'showAssignment'])->middleware('role:teacher,homeroom');
        Route::middleware('role:teacher,homeroom')->group(function () {
            Route::post('assignments', [ElearningController::class, 'storeAssignment']);
            Route::put('assignments/{assignment}', [ElearningController::class, 'updateAssignment']);
            Route::put('assignments/{assignment}/submissions/{submission}/grade', [ElearningController::class, 'gradeSubmission']);
        });
        Route::post('assignments/{assignment}/submit', [ElearningController::class, 'submitAssignment'])->middleware('role:student');

        // ─── CMS Admin ───
        Route::middleware('role:super_admin,admin')->prefix('admin')->group(function () {
            // Posts
            Route::get('posts', [CmsController::class, 'posts']);
            Route::post('posts', [CmsController::class, 'storePost']);
            Route::put('posts/{post}', [CmsController::class, 'updatePost']);
            Route::delete('posts/{post}', [CmsController::class, 'destroyPost']);

            // Post Categories
            Route::get('post-categories', [CmsController::class, 'postCategories']);
            Route::post('post-categories', [CmsController::class, 'storePostCategory']);
            Route::put('post-categories/{postCategory}', [CmsController::class, 'updatePostCategory']);
            Route::delete('post-categories/{postCategory}', [CmsController::class, 'destroyPostCategory']);

            // Pages
            Route::get('pages', [CmsController::class, 'pages']);
            Route::post('pages', [CmsController::class, 'storePage']);
            Route::put('pages/{page}', [CmsController::class, 'updatePage']);
            Route::delete('pages/{page}', [CmsController::class, 'destroyPage']);

            // Galleries
            Route::get('galleries', [CmsController::class, 'galleries']);
            Route::post('galleries', [CmsController::class, 'storeGallery']);
            Route::put('galleries/{gallery}', [CmsController::class, 'updateGallery']);
            Route::delete('galleries/{gallery}', [CmsController::class, 'destroyGallery']);
            Route::post('galleries/{gallery}/images', [CmsController::class, 'uploadGalleryImage']);
            Route::delete('galleries/{gallery}/images/{image}', [CmsController::class, 'destroyGalleryImage']);

            // Agendas
            Route::get('agendas', [CmsController::class, 'agendas']);
            Route::post('agendas', [CmsController::class, 'storeAgenda']);
            Route::put('agendas/{agenda}', [CmsController::class, 'updateAgenda']);
            Route::delete('agendas/{agenda}', [CmsController::class, 'destroyAgenda']);

            // Announcements
            Route::get('announcements', [CmsController::class, 'announcements']);
            Route::post('announcements', [CmsController::class, 'storeAnnouncement']);
            Route::put('announcements/{announcement}', [CmsController::class, 'updateAnnouncement']);
            Route::delete('announcements/{announcement}', [CmsController::class, 'destroyAnnouncement']);

            // Media Library
            Route::get('media', [CmsController::class, 'media']);
            Route::post('media/upload', [CmsController::class, 'uploadMedia']);
            Route::delete('media/{media}', [CmsController::class, 'destroyMedia']);

            // User Management
            Route::get('users', [AdminController::class, 'users']);
            Route::post('users', [AdminController::class, 'storeUser']);
            Route::put('users/{user}', [AdminController::class, 'updateUser']);
            Route::delete('users/{user}', [AdminController::class, 'destroyUser']);

            // Teachers
            Route::get('teachers', [AdminController::class, 'teachers']);
            Route::post('teachers', [AdminController::class, 'storeTeacher']);
            Route::put('teachers/{teacher}', [AdminController::class, 'updateTeacher']);

            // Students
            Route::get('students', [AdminController::class, 'students']);
            Route::post('students', [AdminController::class, 'storeStudent']);
            Route::put('students/{student}', [AdminController::class, 'updateStudent']);
            Route::post('students/promote', [AdminController::class, 'promoteStudents']);

            // Inventory
            Route::get('inventories', [AdminController::class, 'inventories']);
            Route::post('inventories', [AdminController::class, 'storeInventory']);
            Route::put('inventories/{inventory}', [AdminController::class, 'updateInventory']);
            Route::delete('inventories/{inventory}', [AdminController::class, 'destroyInventory']);

            // Downloads
            Route::get('downloads', [AdminController::class, 'downloads']);
            Route::post('downloads', [AdminController::class, 'storeDownload']);
            Route::put('downloads/{download}', [AdminController::class, 'updateDownload']);
            Route::delete('downloads/{download}', [AdminController::class, 'destroyDownload']);

            // Alumni
            Route::get('alumni', [AdminController::class, 'alumni']);

            // Facilities
            Route::post('facilities', [AdminController::class, 'storeFacility']);
            Route::put('facilities/{facility}', [AdminController::class, 'updateFacility']);
            Route::delete('facilities/{facility}', [AdminController::class, 'destroyFacility']);

            // Settings
            Route::get('settings', [AdminController::class, 'settings']);
            Route::put('settings', [AdminController::class, 'updateSettings']);
        });
    });
});
