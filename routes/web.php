<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BiModelController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ContactController;

/*
|--------------------------------------------------------------------------
| Rotas Públicas
|--------------------------------------------------------------------------
*/
Route::get('/',          [PublicController::class, 'home'])->name('home');
Route::get('/sobre',     [PublicController::class, 'sobre'])->name('sobre');
Route::get('/modelos',   [PublicController::class, 'modelos'])->name('modelos');
Route::get('/contato',   [PublicController::class, 'contato'])->name('contato');
Route::post('/contato',  [PublicController::class, 'contatoStore'])->name('contato.store');

/*
|--------------------------------------------------------------------------
| Rotas de Autenticação (Laravel Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Rotas Administrativas (protegidas por autenticação)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Modelos de BI (CRUD completo)
    Route::resource('models',       BiModelController::class);

    // Depoimentos (CRUD completo)
    Route::resource('testimonials', TestimonialController::class);

    // Mensagens de contato (listagem + exclusão)
    Route::get('contacts',              [ContactController::class, 'index'])->name('contacts.index');
    Route::delete('contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');

});
