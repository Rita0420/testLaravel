<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\StudentController;
Route::resource('students', StudentController::class);

// Route::get('/students/create', function () {
//     return view('student.create');
// });
