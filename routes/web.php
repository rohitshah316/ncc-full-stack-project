<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return view('form');
});




//List all tasks

Route::get('/tasks',[TaskController::class,'index'])->name('tasks.index');

Route::get('/task/creates',[TaskController::class,'create'])->name('tasks.create');

Route::get('/tasks',[TaskController::class,'store'])->name('tasks.store');

Route::get('/tasks/{task}',[TaskController::class,'show'])->name('tasks.show');

Route::get('/tasks/{task}/edit',[TaskController::class,'edit'])->name('tasks.edit');

Route::get('/tasks/{task}',[TaskController::class,'update'])->name('tasks.update');

Route::get('/tasks/{task}',[TaskController::class,'destroy'])->name('tasks.destroy');

