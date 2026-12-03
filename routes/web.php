<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;

// Student Controllers
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\CheckoutController as StudentCheckoutController;
use App\Http\Controllers\Student\OrderController as StudentOrderController;
use App\Http\Controllers\Student\LearningController as StudentLearningController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Student\GamificationController as StudentGamificationController;
use App\Http\Controllers\Student\CertificateController as StudentCertificateController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Student\ReviewController as StudentReviewController;

// Teacher Controllers
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\ChapterController as TeacherChapterController;
use App\Http\Controllers\Teacher\LessonController as TeacherLessonController;
use App\Http\Controllers\Teacher\QuizController as TeacherQuizController;
use App\Http\Controllers\Teacher\ScoreController as TeacherScoreController;
use App\Http\Controllers\Teacher\StudentController as TeacherStudentController;
use App\Http\Controllers\Teacher\CategoryController as TeacherCategoryController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::middleware('public.guard')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/courses', [CatalogController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CatalogController::class, 'show'])->name('courses.show');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated Shared Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin,teacher,student,web')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Student Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:student', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses');
    
    // Checkout & Orders
    Route::get('/checkout/{course}', [StudentCheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout/{course}', [StudentCheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders/{order}/payment', [StudentOrderController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/{order}/confirm', [StudentOrderController::class, 'confirm'])->name('orders.confirm');
    Route::get('/transactions', [StudentOrderController::class, 'transactions'])->name('transactions');

    // Learning Room & Lessons
    Route::get('/courses/{course}/learn/{lesson?}', [StudentLearningController::class, 'show'])->name('courses.learn');
    Route::post('/courses/{course}/lessons/{lesson}/complete', [StudentLearningController::class, 'complete'])->name('lessons.complete');

    // Quizzes
    Route::get('/courses/{course}/lessons/{lesson}/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/courses/{course}/lessons/{lesson}/quizzes/{quiz}/submit', [StudentQuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/courses/{course}/lessons/{lesson}/quizzes/{quiz}/result/{attempt}', [StudentQuizController::class, 'result'])->name('quizzes.result');

    // Reviews
    Route::post('/courses/{course}/reviews', [StudentReviewController::class, 'store'])->name('reviews.store');

    // Gamification & Certificates
    Route::get('/gamification', [StudentGamificationController::class, 'index'])->name('gamification');
    Route::get('/certificates', [StudentCertificateController::class, 'index'])->name('certificates');
    Route::get('/certificates/{certificate}/download', [StudentCertificateController::class, 'download'])->name('certificates.download');

    // Profile
    Route::get('/profile', [StudentProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Teacher Protected Routes (Khusus Pengajar: Kelola Kursus, Nilai, Siswa)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:teacher', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

    // Kategori Kursus
    Route::resource('categories', TeacherCategoryController::class)->except(['show']);

    // Manajemen Kursus
    Route::resource('courses', TeacherCourseController::class);
    Route::get('/courses/{course}/manage', [TeacherCourseController::class, 'manage'])->name('courses.manage');

    // Bab (Chapters)
    Route::post('/courses/{course}/chapters', [TeacherChapterController::class, 'store'])->name('chapters.store');
    Route::put('/chapters/{chapter}', [TeacherChapterController::class, 'update'])->name('chapters.update');
    Route::delete('/chapters/{chapter}', [TeacherChapterController::class, 'destroy'])->name('chapters.destroy');

    // Pelajaran (Lessons)
    Route::get('/chapters/{chapter}/lessons/create', [TeacherLessonController::class, 'create'])->name('lessons.create');
    Route::post('/chapters/{chapter}/lessons', [TeacherLessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [TeacherLessonController::class, 'edit'])->name('lessons.edit');
    Route::put('/lessons/{lesson}', [TeacherLessonController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [TeacherLessonController::class, 'destroy'])->name('lessons.destroy');

    // Kuis & Pertanyaan
    Route::get('/lessons/{lesson}/quiz', [TeacherQuizController::class, 'manage'])->name('quizzes.manage');
    Route::post('/lessons/{lesson}/quiz', [TeacherQuizController::class, 'store'])->name('quizzes.store');
    Route::post('/quizzes/{quiz}/questions', [TeacherQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::get('/questions/{question}/edit', [TeacherQuizController::class, 'editQuestion'])->name('quizzes.questions.edit');
    Route::put('/questions/{question}', [TeacherQuizController::class, 'updateQuestion'])->name('quizzes.questions.update');
    Route::delete('/questions/{question}', [TeacherQuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');

    // Nilai & Pengerjaan Kuis Siswa
    Route::get('/scores', [TeacherScoreController::class, 'index'])->name('scores.index');
    Route::get('/scores/{attempt}', [TeacherScoreController::class, 'show'])->name('scores.show');
    Route::put('/scores/{attempt}', [TeacherScoreController::class, 'update'])->name('scores.update');

    // Data Siswa Binaan
    Route::get('/students', [TeacherStudentController::class, 'index'])->name('students.index');
    Route::get('/students/{student}', [TeacherStudentController::class, 'show'])->name('students.show');
});

/*
|--------------------------------------------------------------------------
| Admin Protected Routes (Hanya Pembayaran, Sertifikat, & Melihat Data Murid)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Pembayaran / Transaksi
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{order}', [AdminTransactionController::class, 'show'])->name('transactions.show');
    Route::post('/transactions/{order}/approve', [AdminTransactionController::class, 'approve'])->name('transactions.approve');
    Route::post('/transactions/{order}/reject', [AdminTransactionController::class, 'reject'])->name('transactions.reject');

    // Data Murid (Read-only)
    Route::get('/students', [AdminStudentController::class, 'index'])->name('students.index');
    Route::get('/students/{student}', [AdminStudentController::class, 'show'])->name('students.show');

    // Manajemen Pengajar (Buat Akun & Kelola Akun Teacher)
    Route::resource('teachers', AdminTeacherController::class);

    // Sertifikat
    Route::get('/certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/create', [AdminCertificateController::class, 'create'])->name('certificates.create');
    Route::post('/certificates', [AdminCertificateController::class, 'store'])->name('certificates.store');
    Route::post('/certificates/{certificate}/toggle', [AdminCertificateController::class, 'toggleStatus'])->name('certificates.toggle');
    Route::delete('/certificates/{certificate}', [AdminCertificateController::class, 'destroy'])->name('certificates.destroy');
});
