<?php

use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\Admin\TestingDataController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'permission:dashboard'])->name('dashboard');

Route::get('/modules', [TestingDataController::class, 'modules'])
    ->middleware(['auth', 'verified', 'permission:modules'])
    ->name('admin.modules');

Route::get('/cases', [TestingDataController::class, 'cases'])
    ->middleware(['auth', 'verified', 'permission:cases'])
    ->name('admin.cases');

Route::get('/executions', [TestingDataController::class, 'executions'])
    ->middleware(['auth', 'verified', 'permission:executions'])
    ->name('admin.executions');

Route::view('/settings', 'admin.settings')
    ->middleware(['auth', 'verified', 'permission:settings'])
    ->name('admin.settings');

Route::get('/users', [UserRoleController::class, 'index'])
    ->middleware(['auth', 'verified', 'permission:users'])
    ->name('admin.users.index');

Route::patch('/users/{user}/role', [UserRoleController::class, 'update'])
    ->middleware(['auth', 'verified', 'permission:users'])
    ->name('admin.users.update');

Route::post('/roles', [UserRoleController::class, 'storeRole'])
    ->middleware(['auth', 'verified', 'permission:users'])
    ->name('admin.roles.store');

Route::put('/roles/{roleKey}', [UserRoleController::class, 'updateRole'])
    ->middleware(['auth', 'verified', 'permission:users'])
    ->name('admin.roles.update');

Route::get('/profile', [ProfileController::class, 'edit'])
    ->middleware(['auth', 'verified', 'permission:profile'])
    ->name('profile.edit');

Route::patch('/profile', [ProfileController::class, 'update'])
    ->middleware(['auth', 'verified', 'permission:profile'])
    ->name('profile.update');

Route::delete('/profile', [ProfileController::class, 'destroy'])
    ->middleware(['auth', 'verified', 'permission:profile'])
    ->name('profile.destroy');

require __DIR__.'/auth.php';
