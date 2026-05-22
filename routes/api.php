<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReceitasController;

Route::get('/receitas/buscar', [RoutesController::class, 'buscar']);