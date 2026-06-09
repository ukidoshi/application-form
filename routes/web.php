<?php

use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ApplicationController::class, 'index'])->name('applications.index');
Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
Route::get('/applications/list', [ApplicationController::class, 'list'])->name('applications.list');

Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
