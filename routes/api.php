<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Http\Response;
use App\Http\Controllers\VisiteurController;

Route::post('/visiteur/initpwd', [VisiteurController::class, 'initPasswordAPI']);
Route::post('/visiteur/auth', [VisiteurController::class, 'authAPI']);
Route::get('/visiteur/logout', [VisiteurController::class, 'logoutAPI']);
Route::get('/visiteur/unauthorized', [VisiteurController::class, 'unauthorizedAPI']);
