<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\ProfileController; // <-- 1. IMPORTĂM NOUL CONTROLLER DE PROFIL

/*
|--------------------------------------------------------------------------
| Rutele Publice (vizibile pentru toată lumea)
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('welcome'); });
Route::get('/nos-biens', function () { return view('nos-biens'); });
Route::get('/a-propos', function () { return view('a-propos'); });
Route::get('/contact', function () { return view('contact'); });
Route::get('/blog', function () { return view('blog.index'); });


/*
|--------------------------------------------------------------------------
| Rutele pentru Panoul de Admin și Utilizatori Logați (Securizate)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Ruta pentru Dashboard-ul Breeze
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ==== ACEST BLOC ESTE NOU ȘI REPARĂ EROAREA ====
    // Rutele pentru pagina de Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // ==== SFÂRȘITUL BLOCULUI NOU ====

    // Rutele pentru Panoul tău de Admin
    Route::prefix('admin')->group(function () {
        Route::resource('properties', PropertyController::class);
    });

});


/*
|--------------------------------------------------------------------------
| Rutele de Autentificare (Login, Register, etc.)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';