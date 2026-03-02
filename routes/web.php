<?php

use App\Http\Controllers\PracticeController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/' , [PracticeController::class , "welcomePage"])->name('welcome');
