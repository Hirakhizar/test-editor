<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;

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



Route::get('/', [FileController::class, 'index'])->name('files.index');
Route::get('/files/upload', [FileController::class, 'create'])->name('files.create');
Route::post('/files', [FileController::class, 'store'])->name('files.store');
Route::get('/files/{file}', [FileController::class, 'show'])->name('files.show');
Route::post('/files/{file}/update', [FileController::class, 'update'])->name('files.update');

// endpoint that receives edited PDF and saves to storage
Route::post('/files/{file}/save', [FileController::class, 'saveEdited'])->name('files.save');
