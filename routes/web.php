<?php

use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\StudentController;


//  Route::get('/',[StudentController::class,'index']);

// Route::post('/', [StudentController::class, 'store'])->name('student.store');


// use App\Http\Controllers\RegistrationController;
// use App\Models\Registration;

// Route::get('/registration', [RegistrationController::class, 'index']);
// Route::post('/registration', [RegistrationController::class, 'store'])->name('registration.store');
// // Route::get('/', function () {
// //     return view('student');
// // });
// Route::get('/student/view',[StudentController::class,'view']);



use App\Http\Controllers\UserController;
use App\Models\User;
Route::get('/user',[UserController::class,'index']);
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/view',[UserController::class,'view']);



Route::get('/user/edit/{id}',[UserController::class,'edit']);

Route::get('/user/delete/{id}',[UserController::class,'delete']);

Route::get('/user/status/{id}',[UserController::class,'status']);