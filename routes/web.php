<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});


Route::view('home', 'home')->middleware('check1');
Route::view('about', 'about');

Route::controller(StudentController::class)->group(function () {
    Route::get('show', 'show');
    Route::get('add', 'add');
    Route::get('delete', 'delete');
    Route::get('about/{name}','about');
});

