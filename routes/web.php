<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypedeBienController;
use App\Http\Controllers\AnnonceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|Route::get('/', function () {
    return view('Accueil');
});
*/



Route::get('/', [AnnonceController::class, 'accueil'])->name('Accueil');

Route::get('/contact', function () {
    return view('Contact');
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



Route::resource('typedeBiens', TypedeBienController::class)->middleware(['auth', 'verified']);




// Routes protégées (nécessitent l'authentification)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/Annonces/create', [AnnonceController::class, 'create'])->name('Annonces.create');
    Route::post('/Annonces', [AnnonceController::class, 'store'])->name('Annonces.store');
    Route::get('/Annonces/{Annonce}/edit', [AnnonceController::class, 'edit'])->name('Annonces.edit');
    Route::put('/Annonces/{Annonce}', [AnnonceController::class, 'update'])->name('Annonces.update');
    Route::delete('/Annonces/{Annonce}', [AnnonceController::class, 'destroy'])->name('Annonces.destroy');
});

// Routes publiques (pas besoin d'être connecté)
Route::get('/Annonces', [AnnonceController::class, 'index'])->name('Annonces.index');
Route::get('/Annonces/{Annonce}', [AnnonceController::class, 'show'])->name('Annonces.show');




