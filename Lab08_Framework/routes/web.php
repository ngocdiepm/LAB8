<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

Route::resource('products', ProductController::class)->only(['index','create','store','edit','update','destroy']);
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/users', [UserController::class, 'index'])->name('users.index');

use App\Http\Controllers\AdvancedQueryController;

Route::get('/advanced/products/expensive', [AdvancedQueryController::class, 'expensiveProducts'])->name('advanced.expensive');
Route::get('/advanced/categories/count', [AdvancedQueryController::class, 'productsByCategory'])->name('advanced.categories_count');
Route::get('/advanced/students/courses-count', [AdvancedQueryController::class, 'studentsCourseCount'])->name('advanced.students_courses_count');
