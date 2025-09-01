<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('belajar', [\App\Http\Controllers\RumusController::class, 'index']);
Route::get("kubus", [\App\Http\Controllers\RumusController::class, 'kubus'])->name('kubus');
Route::get("balok", [\App\Http\Controllers\RumusController::class, 'balok'])->name('balok');
Route::get("limas", [\App\Http\Controllers\RumusController::class, 'limas'])->name('limas');
Route::get("tabung", [\App\Http\Controllers\RumusController::class, 'tabung'])->name('tabung');
Route::get("bola", [\App\Http\Controllers\RumusController::class, 'bola'])->name('bola');
Route::post("store_kubus", [\App\Http\Controllers\RumusController::class, 'storeKubus'])->name('store_kubus');
Route::post("store_balok", [\App\Http\Controllers\RumusController::class, 'storeBalok'])->name('store_balok');
Route::post("store_limas", [\App\Http\Controllers\RumusController::class, 'storeLimas'])->name('store_limas');
Route::post("store_tabung", [\App\Http\Controllers\RumusController::class, 'storeTabung'])->name('store_tabung');
Route::post("store_bola", [\App\Http\Controllers\RumusController::class, 'storeBola'])->name('store_bola');
