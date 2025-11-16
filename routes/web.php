<?php

use App\Http\Controllers\AlumniController;
use App\Http\Controllers\Auth\AccessControlController;
use App\Http\Controllers\Auth\RoleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::view('/', 'index')->name('home');

Route::middleware('auth', 'permission')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/change-password', [ProfileController::class, 'chnagePassword'])->name('password.update');
    Route::resource('user', UserController::class);
  

    Route::prefix('setting')->name('setting.')->controller(AccessControlController::class)->group(function () {
        Route::resource('roles', RoleController::class);
        Route::get('role-permission', 'assign_role_module')->name('role_permission');
        Route::get('special-permission', 'assign_permission_module')->name('special_permission');
        Route::get('get-role-permission/{id}', 'getRolePermission')->name('role');
        Route::get('get-user-permission/{id}', 'getUserPermission')->name('user');

        Route::post('assign-role-permission', 'assign_role_permission_store')->name('assign_role_module');
        Route::post('assign-special-permission', 'assign_special_permission_store')->name('assign_module_permission');

    });
});
Route::get('/db', [DashboardController::class, 'db']);

require __DIR__ . '/auth.php';
