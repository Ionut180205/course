<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\ManageUsersController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

///Course
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/courses/{user}', [CourseController::class, 'index']) ->name('courses');


///Course create
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->post('/course/{user}', [CourseController::class, 'create']) ->name('courses.create');

///View Course
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/course/{course}', [CourseController::class, 'view']) ->name('courses.view');

//Edit Course
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/course/edit/{course}', [CourseController::class, 'edit']) ->name('courses.edit');

//Update Course
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->put('/course/edit/{course}', [CourseController::class, 'update']) ->name('courses.update');

//Delete Course
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->delete('/course/delete/{course}', [CourseController::class, 'delete']) ->name('courses.delete');

//Manage Users (Admin)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified', 'can:manage users'
])->get('/admin/manage-users', [ManageUsersController::class, 'index']) ->name('admin.manage_users');
