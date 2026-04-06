<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutoresController;
use App\Http\Controllers\LibrosController;
use App\Http\Controllers\BodegaController;
use App\Http\Controllers\ProductoController;

Route::get('/autores',[AutoresController::class, 'index']);
Route::post('/autores',[AutoresController::class, 'store']);
Route::put('/autores/{idAutor}',[AutoresController::class, 'update']);
Route::delete('/autores/{idAutor}',[AutoresController::class, 'destroy']);

Route::get('/libros',[LibrosController::class, 'index']);
Route::post('/libros',[LibrosController::class, 'store']);
Route::put('/libros/{idLibro}',[LibrosController::class, 'update']);
Route::delete('/libros/{idLibro}',[LibrosController::class, 'destroy']);
Route::get('/libros/buscar/{titulo}',[LibrosController::class, 'buscar']);


Route::get('/bodegas',[BodegaController::class, 'index']);
Route::post('/bodegas',[BodegaController::class, 'store']);
Route::put('/bodegas/{id}',[BodegaController::class, 'update']);
Route::delete('/bodegas/{id}',[BodegaController::class, 'destroy']);
Route::get('/bodegas/buscar/{nombre}',[BodegaController::class, 'buscar']);

Route::get('/productos',[ProductoController::class, 'index']);
Route::post('/productos',[ProductoController::class, 'store']);
Route::put('/productos/{id}',[ProductoController::class, 'update']);
Route::delete('/productos/{id}',[ProductoController::class, 'destroy']);   
Route::get('/productos/buscar/{nombre}',[ProductoController::class, 'buscar']); 