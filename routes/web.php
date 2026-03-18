<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ActivityController;

Route::resource('subjects', SubjectController::class);

Route::get('/subjects/{subject}/activities/create', [ActivityController::class, 'create'])->name('activities.create');

Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('activities.edit');
Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
Route::get('/subjects/{subject}/activities/create', [ActivityController::class, 'create'])->name('activities.create');
Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('activities.edit');

Route::get('/', function () {
    return view('welcome');
});