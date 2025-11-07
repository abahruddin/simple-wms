<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\RoleMiddleware;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',[AuthController::class,'logout']);

    Route::get('/barang',[BarangController::class,'index']);
    Route::get('/barang/{id}',[BarangController::class,'show']);

    Route::middleware(RoleMiddleware::class.':admin')->group(function(){
        Route::post('/barang',[BarangController::class,'store']);
        Route::put('/barang/{id}',[BarangController::class,'update']);
        Route::delete('/barang/{id}',[BarangController::class,'destroy']);

        Route::get('/user',[UserController::class,'index']);
        Route::post('/user',[UserController::class,'store']);
        Route::put('/user/{id}',[UserController::class,'update']);
        Route::delete('/user/{id}',[UserController::class,'destroy']);
    });

    Route::get('/transaksi',[TransaksiController::class,'index']);
    Route::post('/transaksi',[TransaksiController::class,'store']);
    Route::get('/transaksi/summary',[TransaksiController::class,'summary']);
});