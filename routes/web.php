<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


 

 Route::get('/',[StudentController::class,'index']);


Route::post('/', [StudentController::class, 'store'])->name('student.store');


use App\Http\Controllers\RegistrationController;

Route::get('/registration', [RegistrationController::class, 'index']);
Route::post('/registration', [RegistrationController::class, 'store'])->name('registration.store');
// Route::get('/', function () {
//     return view('student');
// });
