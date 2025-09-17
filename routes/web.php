<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DatabaseController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [DatabaseController::class, 'index'])->name('index');
Route::post('/connect', [DatabaseController::class, 'connect'])->name('connect');
// Route::delete('/delete/{id}', [DatabaseController::class, 'delete'])->name('delete');
Route::delete('/delete/{database}/{cbSession}', [DatabaseController::class, 'delete'])->name('delete');
Route::post('/deleteAll', [DatabaseController::class, 'deleteAll'])->name('deleteAll');