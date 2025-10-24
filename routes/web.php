<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\TeachersMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::prefix('students')->controller(StudentController::class)->group(function () {
    Route::get('/', 'index')->name('students.index');
    Route::view('add', 'students.add')->name('students.add');
    Route::post('store', 'store')->name('students.store');
    Route::get('edit/{id}', 'edit')->name('students.edit');
    Route::post('update/{id}', 'update')->name('students.update');
    Route::delete('delete/{id}', 'destroy')->name('students.destroy');
}); 
Route::prefix('teachers')->controller(TeacherController::class)->group(function () {
    Route::get('/', 'index')->name('teachers.index');
    Route::view('add', 'teachers.add')->name('teachers.add');
    Route::post('store', 'store')->name('teachers.store');
    Route::get('edit/{id}', 'edit')->name('teachers.edit');
    Route::post('update/{id}', 'update')->name('teachers.update');
    Route::delete('delete/{id}', 'destroy')->name('teachers.destroy');
}); 
