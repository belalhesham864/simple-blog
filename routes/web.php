<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\PostsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('showall',[PostController::class,'index'])->name('show');
Route::get('show/{id}',[PostController::class,'show'])->name('showpost');
Route::get('editpost/{id}',[PostController::class,'edit'])->name('edit');
Route::post('updatd/{id}',[PostController::class,'update'])->name('update');

Route::get('created',[PostController::class,'created'])->name('created');
Route::post('create',[PostController::class,'store'])->name('store');
Route::get('delete/{id}',[PostController::class,'delete'])->name('delete');
