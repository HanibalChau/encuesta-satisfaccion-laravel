<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*
//Las siguientes partes establecen la conección con la vista con los métodos get y post
*/
Route::get('/', [TaskController::class, 'index']);
Route::post('/', [TaskController::class, 'store']);


