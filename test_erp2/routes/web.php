<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\Admin\SystemLogController;

/*
|--------------------------------------------------------------------------
| Ana Sayfa – Girişe Yönlendir
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Breeze Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Kimlik Doğrulaması Gerektiren Tüm Sayfalar
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard – Kullanıcı Rolüne Göre Yönlendirme
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match ($user->role) {
            'superadmin' => redirect()->route('bayiler.index'),
            'admin'      => redirect()->route('admin.dashboard'),
            default      => view('dashboard'),
        };
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Profil Düzenleme
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');

    /*
    |--------------------------------------------------------------------------
    | SÜPERADMIN – Bayi (Tenant) Yönetimi
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:superadmin')->prefix('bayiler')->name('bayiler.')->group(function () {
        Route::get('/', [TenantController::class, 'index'])->name('index');
        Route::get('/olustur', [TenantController::class, 'create'])->name('create');
        Route::post('/', [TenantController::class, 'store'])->name('store');
        Route::get('/{id}/duzenle', [TenantController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TenantController::class, 'update'])->name('update');
        Route::post('/{id}/toggle', [TenantController::class, 'toggle'])->name('toggle');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN & SÜPERADMIN – Ortak Kullanıcı Yönetimi
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,superadmin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN & SÜPERADMIN – Proje, Dosya ve Atama İşlemleri
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin,superadmin')->group(function () {
        Route::resource('projects', ProjectController::class);
        Route::get('/projects/{project}/files/create', [FileController::class, 'create'])->name('files.create');
        Route::post('/projects/{project}/files', [FileController::class, 'store'])->name('files.store');
        Route::get('/files/{file}/edit', [FileController::class, 'edit'])->name('files.edit');
        Route::put('/files/{file}', [FileController::class, 'update'])->name('files.update');
        Route::get('/files/{file}/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/files/{file}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN ÖZEL – Admin Paneli ve Yönetim Sayfaları
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/translators', [AdminController::class, 'translators'])->name('translators');
        
        // MOLALAR
        Route::prefix('breaks')->name('breaks.')->group(function () {
            Route::get('/settings', [AdminController::class, 'breakSettings'])->name('settings');
            Route::get('/status', [AdminController::class, 'breakStatus'])->name('status');
        });
        
        // RAPORLAR
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/system', [SystemLogController::class, 'index'])->name('system');
            Route::get('/break', [AdminController::class, 'breakReports'])->name('break');
            Route::get('/file', [AdminController::class, 'fileReports'])->name('file');
        });
        
        // AYARLAR
        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/user', [AdminController::class, 'userSettings'])->name('user');
            Route::get('/system', [AdminController::class, 'systemSettings'])->name('system');
            Route::get('/tariff', [AdminController::class, 'tariffSettings'])->name('tariff');
            Route::get('/customer', [AdminController::class, 'customerSettings'])->name('customer');
        });
    });

});