<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LivroController;

Route::get('/', function () {
    return redirect()->route('livros.index');
});

Route::get('/login', [AuthController::class, 'showForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::resource('livros', LivroController::class)->only(['index', 'show']);

Route::middleware('auth.session')->group(function () {
    Route::resource('livros', LivroController::class)->except(['index', 'show']);
});

Route::get('/theme/toggle', function () {

    $current = session('theme', 'light');

    // alterna entre claro e escuro
    $new = $current === 'light' ? 'dark' : 'light';

    session(['theme' => $new]);

    return back();

})->name('theme.toggle');
