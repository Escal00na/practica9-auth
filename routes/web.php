<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/ruta1', function () {
    return 'Ruta 1';
})->middleware('solo.celular');

Route::get('/ruta2', function () {
    return 'Ruta 2';
})->middleware('solo.celular');

Route::get('/ruta3', function () {
    return 'Ruta 3';
})->middleware('solo.celular');

Route::get('/movil', function () {
    return 'Bienvenido desde un dispositivo móvil';
});

Route::middleware('auth')->group(function () {
    Route::get('/perfil', function () {
        return view('perfil', [
            'user' => auth()->user()
        ]);
    })->name('perfil');
});