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

Route::view('/ia', 'admin.ia.index')
    ->middleware(['auth', 'verified', 'permission:ia'])
    ->name('admin.ia.index');

Route::view('/ia/chatbot', 'admin.ia.chatbot')
    ->middleware(['auth', 'verified', 'permission:ia.chatbot'])
    ->name('admin.ia.chatbot');

Route::view('/ia/prompts', 'admin.ia.prompts')
    ->middleware(['auth', 'verified', 'permission:ia.prompts'])
    ->name('admin.ia.prompts');

Route::view('/ia/evaluaciones', 'admin.ia.evaluaciones')
    ->middleware(['auth', 'verified', 'permission:ia.evaluaciones'])
    ->name('admin.ia.evaluaciones');

Route::view('/ia/historial', 'admin.ia.historial')
    ->middleware(['auth', 'verified', 'permission:ia.historial'])
    ->name('admin.ia.historial');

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
