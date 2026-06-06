<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\Dashboard\TeacherController;
use App\Http\Controllers\Dashboard\FacilityController;
use App\Http\Controllers\Dashboard\AchievementController;
use App\Http\Controllers\Dashboard\AgendaController;
use App\Http\Controllers\Dashboard\GalleryController;
use App\Http\Controllers\Dashboard\DownloadController;
use App\Http\Controllers\Dashboard\ExtracurricularController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\AcademicYearController;
use App\Http\Controllers\Dashboard\SchoolClassController;
use App\Http\Controllers\Dashboard\SubjectController;
use App\Http\Controllers\Dashboard\ScheduleController;
use App\Http\Controllers\Dashboard\GradeController;
use App\Http\Controllers\Dashboard\AttendanceController;
use App\Http\Controllers\Dashboard\ReportCardController;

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

// Public Routes (Website Utama)
Route::controller(WebController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/profil', 'profile')->name('profile');
    Route::get('/profil/guru', 'teachers')->name('profile.teachers');
    Route::get('/profil/ekskul', 'extracurriculars')->name('profile.extracurriculars');

    Route::get('/berita', 'newsIndex')->name('news.index');
    Route::get('/berita/{slug}', 'newsShow')->name('news.show');

    Route::get('/prestasi', 'achievements')->name('achievements');
    Route::get('/fasilitas', 'facilities')->name('facilities');

    Route::get('/galeri', 'galleryIndex')->name('gallery.index');
    Route::get('/galeri/{slug}', 'galleryShow')->name('gallery.show');

    Route::get('/agenda', 'agenda')->name('agenda');
    Route::get('/download', 'download')->name('download');
    Route::get('/alumni', 'alumni')->name('alumni');
});

// PPDB Routes
Route::prefix('ppdb')->name('ppdb.')->group(function () {
    Route::get('/', [WebController::class, 'ppdbIndex'])->name('index');
    Route::get('/daftar', [WebController::class, 'ppdbRegister'])->name('register');
    Route::get('/status', [WebController::class, 'ppdbStatus'])->name('status');
});

// Auth Routes (Akan diarahkan ke Fortify/Breeze atau custom login view kita)
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [WebController::class, 'ajaxLogin'])->name('login.post');
Route::post('/logout', [WebController::class, 'webLogout'])->name('logout');

// Dashboard Routes (Placeholder untuk Phase 4)
Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [App\Http\Controllers\Dashboard\DashboardController::class, 'index'])->name('index');

    // Profile
    Route::get('/profile', [App\Http\Controllers\Dashboard\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\Dashboard\ProfileController::class, 'update'])->name('profile.update');

    // CMS - Settings
    Route::get('/settings', [App\Http\Controllers\Dashboard\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Dashboard\SettingController::class, 'update'])->name('settings.update');

    // CMS Modules
    Route::prefix('cms')->name('cms.')->group(function () {
        Route::resource('posts', PostController::class);
        Route::resource('teachers', TeacherController::class);
        Route::resource('facilities', FacilityController::class);
        Route::resource('achievements', AchievementController::class);
        Route::resource('agendas', AgendaController::class);
        Route::resource('galleries', GalleryController::class);
        Route::delete('galleries/images/{image}', [GalleryController::class, 'destroyImage'])->name('galleries.images.destroy');
        Route::resource('downloads', DownloadController::class);
        Route::resource('extracurriculars', ExtracurricularController::class);
    });

    // Academic Modules
    Route::prefix('academic')->name('academic.')->group(function () {
        Route::resource('years', AcademicYearController::class);
        Route::resource('classes', SchoolClassController::class);
        Route::resource('subjects', SubjectController::class);
    });
    Route::resource('students', \App\Http\Controllers\Dashboard\StudentController::class);
    Route::resource('schedules', ScheduleController::class)->names('academic.schedules');
    Route::post('grades/bulk', [\App\Http\Controllers\Dashboard\GradeController::class, 'bulkStore'])->name('grades.bulk-store');
    Route::get('grades/weights', [\App\Http\Controllers\Dashboard\GradeWeightController::class, 'index'])->name('grades.weights.index');
    Route::post('grades/weights', [\App\Http\Controllers\Dashboard\GradeWeightController::class, 'store'])->name('grades.weights.store');
    Route::resource('grades', \App\Http\Controllers\Dashboard\GradeController::class);
    Route::resource('attendance', AttendanceController::class)->parameters(['attendance' => 'attendance']);
    Route::resource('report-cards', ReportCardController::class)->parameters(['report-cards' => 'reportCard']);

    // User Management
    Route::resource('users', \App\Http\Controllers\Dashboard\UserController::class);
});
