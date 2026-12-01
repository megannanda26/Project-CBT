<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\Admin\AchievementController as AdminAchievementController;
use App\Http\Controllers\Admin\ExtracurricularController as AdminExtracurricularController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Instructor\ActivityController as InstructorActivityController;
use App\Http\Controllers\Instructor\AttendanceController as InstructorAttendanceController;
use App\Http\Controllers\Student\AttendanceController as StudentAttendanceController;
use App\Http\Controllers\Student\ExtracurricularController as StudentExtracurricularController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Models\Achievement;
use App\Models\Extracurricular;
use App\Models\Student;
use Illuminate\Support\Facades\Route;

// Halaman Depan / Publik (Portal Sekolah)
Route::get('/', function () {
    $extracurriculars = Extracurricular::with('instructor')
        ->withCount('students')
        ->take(3)
        ->get();

    $achievements = Achievement::with('extracurricular')
        ->latest('achieved_date')
        ->take(3)
        ->get();

    $totalStudents = Student::where('registration_status', 'accepted')->count();
    $totalEkskul = Extracurricular::count();
    $totalAchievements = Achievement::count();

    return view('home', compact('extracurriculars', 'achievements', 'totalStudents', 'totalEkskul', 'totalAchievements'));
})->name('home');

// Galeri Prestasi Publik
Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');

// Katalog Ekstrakurikuler (publik, dapat diakses guest & siswa)
Route::get('/student/extracurriculars', [StudentExtracurricularController::class, 'index'])->name('student.extracurriculars.index');

// Rute Autentikasi (Hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rute Logout (Untuk yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute Khusus Administrator
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::get('/extracurriculars/data', [AdminExtracurricularController::class, 'data'])->name('extracurriculars.data');
    Route::resource('extracurriculars', AdminExtracurricularController::class);

    // Verifikasi Pendaftaran Siswa
    Route::get('/registrations/data', [AdminRegistrationController::class, 'data'])->name('registrations.data');
    Route::get('/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
    Route::patch('/registrations/{student}/approve', [AdminRegistrationController::class, 'approve'])->name('registrations.approve');
    Route::patch('/registrations/{student}/reject', [AdminRegistrationController::class, 'reject'])->name('registrations.reject');

    // Manajemen Prestasi Kejuaraan
    Route::get('/achievements/data', [AdminAchievementController::class, 'data'])->name('achievements.data');
    Route::resource('achievements', AdminAchievementController::class);

    // Manajemen Akun Pengguna (Siswa & Instruktur)
    Route::get('/users/template', [AdminUserController::class, 'template'])->name('users.template');
    Route::get('/users/import', [AdminUserController::class, 'importForm'])->name('users.import.form');
    Route::post('/users/import', [AdminUserController::class, 'import'])->name('users.import');
    Route::post('/users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');
    Route::get('/users/data', [AdminUserController::class, 'data'])->name('users.data');
    Route::resource('users', AdminUserController::class)->only(['index', 'create', 'store', 'destroy']);
});

// Rute Khusus Pembina (Instructor)
Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'instructor'])->name('dashboard');

    // Agenda Kegiatan & Presensi Pertemuan
    Route::get('/activities/data', [InstructorActivityController::class, 'data'])->name('activities.data');
    Route::resource('activities', InstructorActivityController::class);
    Route::get('/activities/{activity}/attendance', [InstructorAttendanceController::class, 'show'])->name('attendances.show');
    Route::post('/activities/{activity}/attendance', [InstructorAttendanceController::class, 'store'])->name('attendances.store');
    Route::get('/activities/{activity}/attendance/export', [InstructorAttendanceController::class, 'export'])->name('attendances.export');
});

// Rute Khusus Siswa (Student)
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');

    // Pengajuan Pendaftaran Ekskul (hanya siswa login)
    Route::post('/extracurriculars/{extracurricular}/apply', [StudentExtracurricularController::class, 'apply'])->name('extracurriculars.apply');
    Route::delete('/extracurriculars/cancel', [StudentExtracurricularController::class, 'cancel'])->name('extracurriculars.cancel');
    Route::post('/extracurriculars/leave', [StudentExtracurricularController::class, 'requestLeave'])->name('extracurriculars.leave');

    // Rekap Presensi Siswa
    Route::get('/attendances', [StudentAttendanceController::class, 'index'])->name('attendances.index');

    // Edit Data Diri & Ganti Password Siswa
    Route::patch('/profile', [StudentProfileController::class, 'update'])->name('profile.update');
    Route::patch('/password', [StudentProfileController::class, 'updatePassword'])->name('password.update');
});
