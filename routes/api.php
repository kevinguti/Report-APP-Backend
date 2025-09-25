<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SigRegistroController;

Route::get('/user', function (Request $request) {
    return "hola";
});

Route::post('/sig_registros', [SigRegistroController::class, 'store']);
