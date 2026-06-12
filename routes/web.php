<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BandaController;
use App\Http\Controllers\MusicaController;
use App\Http\Controllers\SetlistController;
use App\Http\Controllers\CompromissoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RedeSocialController;
use App\Http\Controllers\MembroController;


/*
|--------------------------------------------------------------------------
| Rotas Públicas
|--------------------------------------------------------------------------
*/

// Rota inicial
Route::get('/', function () {
    return auth()->check() ? redirect()->route('home') : redirect()->route('login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Registro
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Rotas Protegidas (usuário autenticado)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Banda
    Route::get('/banda', [BandaController::class, 'index'])->name('banda.index');
    Route::get('/banda/create', [BandaController::class, 'create'])->name('banda.create');
    Route::post('/banda', [BandaController::class, 'store'])->name('banda.store');
    Route::get('/banda/{id}', [BandaController::class, 'show'])->name('banda.show');
    Route::get('/banda/{id}/edit', [BandaController::class, 'edit'])->name('banda.edit');
    Route::put('/banda/{id}', [BandaController::class, 'update'])->name('banda.update');
    Route::delete('/banda/{id}', [BandaController::class, 'destroy'])->name('banda.destroy');

    // Musica
    Route::get('/musica', [MusicaController::class, 'index'])->name('musica.index');
    Route::get('/musica/create', [MusicaController::class, 'create'])->name('musica.create');
    Route::post('/musica', [MusicaController::class, 'store'])->name('musica.store');
    Route::get('/musica/{id}', [MusicaController::class, 'show'])->name('musica.show');
    Route::get('/musica/{id}/edit', [MusicaController::class, 'edit'])->name('musica.edit');
    Route::put('/musica/{id}', [MusicaController::class, 'update'])->name('musica.update');
    Route::delete('/musica/{id}', [MusicaController::class, 'destroy'])->name('musica.destroy');

    // Setlist
    Route::get('/setlist', [SetlistController::class, 'index'])->name('setlist.index');
    Route::get('/setlist/create', [SetlistController::class, 'create'])->name('setlist.create');
    Route::post('/setlist', [SetlistController::class, 'store'])->name('setlist.store');
    Route::get('/setlist/{id}', [SetlistController::class, 'show'])->name('setlist.show');
    Route::get('/setlist/{id}/edit', [SetlistController::class, 'edit'])->name('setlist.edit');
    Route::put('/setlist/{id}', [SetlistController::class, 'update'])->name('setlist.update');
    Route::delete('/setlist/{id}', [SetlistController::class, 'destroy'])->name('setlist.destroy');
    Route::post('/setlist/{id}/add-musica', [SetlistController::class, 'addMusica'])->name('setlist.addMusica');
    Route::delete('/setlist/{id}/remove-musica/{musica_id}', [SetlistController::class, 'removeMusica'])->name('setlist.removeMusica');

    // Compromisso
    Route::get('/compromisso', [CompromissoController::class, 'index'])->name('compromisso.index');
    Route::get('/compromisso/create', [CompromissoController::class, 'create'])->name('compromisso.create');
    Route::post('/compromisso', [CompromissoController::class, 'store'])->name('compromisso.store');
    Route::get('/compromisso/{id}', [CompromissoController::class, 'show'])->name('compromisso.show');
    Route::get('/compromisso/{id}/edit', [CompromissoController::class, 'edit'])->name('compromisso.edit');
    Route::put('/compromisso/{id}', [CompromissoController::class, 'update'])->name('compromisso.update');
    Route::delete('/compromisso/{id}', [CompromissoController::class, 'destroy'])->name('compromisso.destroy');

    /* Cronograma
    Route::get('/cronograma', [CronogramaController::class, 'index'])->name('cronograma.index');
    Route::get('/cronograma/{id}', [CronogramaController::class, 'show'])->name('cronograma.show');*/

    // Membros da Banda
    Route::post('/banda/{banda_id}/membro', [MembroController::class, 'store'])->name('banda.addMembro');
    Route::put('/membros/{id}', [MembroController::class, 'update'])->name('membros.update');
    Route::delete('/membros/{id}', [MembroController::class, 'destroy'])->name('membros.destroy');

    // Redes Sociais da Banda
    Route::post('/redes-sociais', [RedeSocialController::class, 'store'])->name('redes.store');
    Route::delete('/redes-sociais/{id}', [RedeSocialController::class, 'destroy'])->name('redes.destroy');
    Route::put('/redes/{id}', [RedeSocialController::class, 'update'])->name('redes.update');



});
