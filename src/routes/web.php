
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TimetableEntryController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/entries', [TimetableEntryController::class, 'index'])
        ->name('entries.index');

    Route::get('/entries/create', [TimetableEntryController::class, 'create'])
        ->name('entries.create');

    Route::post('/entries', [TimetableEntryController::class, 'store'])
        ->name('entries.store');

    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    Route::post('/courses/{course}', [CourseController::class, 'store'])
        ->name('courses.store');

    Route::delete('/entries/{entry}', [TimetableEntryController::class, 'destroy'])
        ->name('entries.destroy');
});

