<?php

use Illuminate\Support\Facades\Route;
use App\Models\ProfileSetting;
use App\Models\Education;
use App\Models\CampusActivity;
use App\Models\Counter;
use App\Models\Experience;
use App\Models\Achievement;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\CounterController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\AchievementController;

// Route untuk Mengganti Bahasa Halaman
Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('switch.lang');

// Halaman Utama Portofolio
Route::get('/', function () {
    $locale = app()->getLocale();
    
    return view('portfolio', [
        'profile' => ProfileSetting::first(),
        'education' => Education::first(),
        'activities' => CampusActivity::all(),
        'counter' => Counter::first(),
        'projects' => Experience::where('type', 'project')->get(),
        'workExperiences' => Experience::where('type', 'work')->get(),
        'achievements' => Achievement::all(),
        'currentLocale' => $locale
    ]);
})->name('portfolio.home');

// Grup Route CMS Admin (Dipisahkan Jalurnya)
Route::prefix('admin-panel')->group(function () {
    // Rute untuk yang belum login (Guest)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
    });

    // Rute yang membutuhkan autentikasi (Admin Area)
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // Rute CRUD Profile & About
        Route::get('/profile', [ProfileController::class, 'index'])->name('admin.profile.index');
        Route::put('/profile/update', [ProfileController::class, 'update'])->name('admin.profile.update');

        // Education & Campus Activities
        Route::get('/education', [EducationController::class, 'index'])->name('admin.education.index');
        Route::put('/education/update', [EducationController::class, 'update'])->name('admin.education.update');
        Route::post('/education/activity', [EducationController::class, 'storeActivity'])->name('admin.activity.store');
        Route::put('/education/activity/{id}', [EducationController::class, 'updateActivity'])->name('admin.activity.update');
        Route::delete('/education/activity/{id}', [EducationController::class, 'destroyActivity'])->name('admin.activity.destroy');

        // Counters
        Route::get('/counters', [CounterController::class, 'index'])->name('admin.counters.index');
        Route::put('/counters/update', [CounterController::class, 'update'])->name('admin.counters.update');

        // Experiences (Project & Work)
        Route::get('/experiences', [ExperienceController::class, 'index'])->name('admin.experiences.index');
        Route::post('/experiences', [ExperienceController::class, 'store'])->name('admin.experiences.store');
        Route::put('/experiences/{id}', [ExperienceController::class, 'update'])->name('admin.experiences.update');
        Route::delete('/experiences/{id}', [ExperienceController::class, 'destroy'])->name('admin.experiences.destroy');

        // Achievements
        Route::get('/achievements', [AchievementController::class, 'index'])->name('admin.achievements.index');
        Route::post('/achievements', [AchievementController::class, 'store'])->name('admin.achievements.store');
        Route::put('/achievements/{id}', [AchievementController::class, 'update'])->name('admin.achievements.update');
        Route::delete('/achievements/{id}', [AchievementController::class, 'destroy'])->name('admin.achievements.destroy');

        // Nanti route CRUD (Home, About, Education, dll) kita masukkan di dalam blok ini
    });
});