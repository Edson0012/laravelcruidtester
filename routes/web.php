<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PacienteController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/logar', [UserController::class, 'logar'])->name('logar');
Route::get('/createUser', [UserController::class, 'createUser'])->name('createUser');
Route::post('/registerUser', [UserController::class, 'registerUser'])->name('registerUser');

Route::middleware('auth')->controller(PacienteController::class)->prefix('pacientes')->group(function () {
    Route::get('/index', 'index')->name('pacientes.index');
    Route::get('/create', 'create')->name('pacientes.create');
    Route::post('/store', 'store')->name('pacientes.store');
    Route::get('/{id}', 'show')->name('pacientes.show');
    Route::get('/{id}/edit', 'edit')->name('pacientes.edit');
    Route::put('/{id}', 'update')->name('pacientes.update');
    Route::delete('/{id}', 'destroy')->name('pacientes.destroy');
});

Route::middleware('auth')->controller(UserController::class)->prefix('users')->group(function () {
    Route::post('/logout', 'logout')->name('users.logout');
});