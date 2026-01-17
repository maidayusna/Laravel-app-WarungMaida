<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);

///Route untuk menu
Route::get('/menu', [App\Http\Controllers\MenuController::class, 'index']);
Route::get('/menu/create', [App\Http\Controllers\MenuController::class, 'create']);
Route::post('/menu', [App\Http\Controllers\MenuController::class, 'store']);
Route::get('/menu/{id}/edit', [App\Http\Controllers\MenuController::class, 'edit']);
Route::put('/menu/{id}', [App\Http\Controllers\MenuController::class, 'update']);
Route::delete('/menu/{id}', [App\Http\Controllers\MenuController::class, 'destroy']);

///Route untuk transaksi
Route::get('/transaksi', [App\Http\Controllers\TransaksiController::class, 'index']);
Route::get('/transaksi/{id}/cetak_nota', [App\Http\Controllers\TransaksiController::class, 'cetak_nota']);
Route::get('/transaksi/create', [App\Http\Controllers\TransaksiController::class, 'create']);
Route::post('/transaksi', [App\Http\Controllers\TransaksiController::class, 'store']);
Route::get('/transaksi/{id}/edit', [App\Http\Controllers\TransaksiController::class, 'edit']);
Route::put('/transaksi/{id}', [App\Http\Controllers\TransaksiController::class, 'update']);
Route::delete('/transaksi/{id}', [App\Http\Controllers\TransaksiController::class, 'destroy']);

///Route untuk history
Route::get('/history', [App\Http\Controllers\HistoryController::class, 'index']);
Route::get('/history/cetak', [App\Http\Controllers\HistoryController::class, 'cetak']);
Route::get('/history/create', [App\Http\Controllers\HistoryController::class, 'create']);
Route::post('/history', [App\Http\Controllers\HistoryController::class, 'store']);
Route::get('/history/{id}/edit', [App\Http\Controllers\HistoryController::class, 'edit']);
Route::put('/history/{id}', [App\Http\Controllers\HistoryController::class, 'update']);
Route::delete('/history/{id}', [App\Http\Controllers\HistoryController::class, 'destroy']);
