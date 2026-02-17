<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\EmployeeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Student Routes
Route::get('/student', [StudentController::class, 'index'])->name('student.index');
Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');
Route::get('/student/show', [StudentController::class, 'show'])->name('student.list');
Route::get('/student/edit', [StudentController::class, 'edit'])->name('student.edit');
Route::get('/student/update', [StudentController::class, 'update'])->name('student.update');
// Route::get('/student/destroy', [StudentController::class, 'destroy'])->name('student.destroy');
Route::get('/student/destroy/{id?}', [StudentController::class, 'destroy'])->name('student.destroy');

// Employee Routes
Route::get('/employee', [EmployeeController::class, 'index'])->name('employee.index');
Route::post('/employee/store', [EmployeeController::class, 'store'])->name('employee.store');
Route::get('/employee/list', [EmployeeController::class, 'create'])->name('employee.list');
Route::get('/employee/show', [EmployeeController::class, 'show'])->name('employee.show');
Route::get('/employee/filters', [EmployeeController::class, 'showfilters'])->name('employee.showfilters');
