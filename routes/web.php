<?php

use App\Http\Controllers\Admin\courseController;
use App\Http\Controllers\Admin\dashboardcontroller;
use App\Http\Controllers\Admin\departmentController;
use App\Http\Controllers\Admin\enrollmentController;
use App\Http\Controllers\Admin\professorController;
use App\Http\Controllers\Admin\studentController;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\homeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Home Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [homeController::class,'index'])->name('home.index');
Route::get('/about', [homeController::class,'about'])->name('home.about');
Route::get('/contact', [homeController::class,'contact'])->name('home.contact');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [dashboardcontroller::class,'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Resources
|--------------------------------------------------------------------------
*/

Route::resource('student', studentController::class);
Route::resource('course', courseController::class);
Route::resource('professor', professorController::class);
Route::resource('department', departmentController::class);
Route::resource('enrollment', enrollmentController::class);

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/adminLogin', [authController::class,'adminLogin'])->name('admin.login');
Route::post('/adminLogin', [authController::class,'adminCheckLogin'])->name('admin.adminCheckLogin');
