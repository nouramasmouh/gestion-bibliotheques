<?php

use App\Http\Controllers\BibliothequeController;
use App\Http\Controllers\ExemplaireController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/bibliotheques');

Route::resource('bibliotheques', BibliothequeController::class)->except(['show']);
Route::resource('exemplaires', ExemplaireController::class)->except(['show']);