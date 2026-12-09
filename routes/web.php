<?php

use App\Http\Controllers\AgenceController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('home');

Route::post('agences/{agence}/cloturer', [AgenceController::class, 'cloturer'])->name('agences.cloturer');
Route::resource('agences', AgenceController::class);

Route::post('clients/{client}/desactiver', [ClientController::class, 'desactiver'])->name('clients.desactiver');
Route::resource('clients', ClientController::class);

Route::post('comptes/{compte}/titulaires', [CompteController::class, 'ajouterTitulaire'])->name('comptes.titulaires.store');
Route::post('comptes/{compte}/cloturer', [CompteController::class, 'cloturer'])->name('comptes.cloturer');
Route::post('comptes/{compte}/operations', [CompteController::class, 'operation'])->name('comptes.operations.store');
Route::resource('comptes', CompteController::class);
