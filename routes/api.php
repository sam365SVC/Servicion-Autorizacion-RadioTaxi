<?php

use App\Http\Controllers\Autorizacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/Autorizacion',[Autorizacion::class,'Autorizacion']);
