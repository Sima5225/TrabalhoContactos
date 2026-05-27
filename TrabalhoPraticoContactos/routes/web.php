<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ContactController::class, 'index'])->name('home');
Route::get('/formulario', fn () => redirect()->route('contactos.create'));
Route::get('/contactos', [ContactController::class, 'index'])->name('contactos.index');
Route::get('/contactos/create', [ContactController::class, 'create'])->name('contactos.create');
Route::resource('contactos', ContactController::class)->except(['index', 'create']);
