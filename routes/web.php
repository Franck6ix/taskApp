<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

//A partir de la route '/' charger le methode index de TaskController nommée TAsk_index.
//Affichage du formulaire et le liste de taches

Route::get('/', [TaskController::class, 'index'])->name('task.index');
//Enregistrement de la tache via la methode Post de ma toute.

Route::post('/', [TaskController::class, 'store'])->name('task.store');
//Route::get('/', [TaskController::class, 'index'])->name('Task_index');

// modifiaction de l'etat d'une tache.
Route::put('/{task}', [TaskController::class, 'update'])->name('task.update');

// supppression d'une tache.
Route::delete('/{task}', [TaskController::class, 'destroy'])->name('task.destroy');