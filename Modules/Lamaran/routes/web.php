<?php

use Illuminate\Support\Facades\Route;
use Modules\Lamaran\Http\Controllers\LamaranController;

Route::middleware('auth')->group(function (): void {
    Route::get('/lamaran', [LamaranController::class, 'index'])->name('lamaran.index');
    Route::get('/lamaran/data', [LamaranController::class, 'data'])->name('lamaran.data');
    Route::post('/lamaran', [LamaranController::class, 'store'])->middleware('role:pelamar')->name('lamaran.store');
    Route::put('/lamaran/{id}', [LamaranController::class, 'update'])->middleware('role:pelamar')->name('lamaran.update');
    Route::delete('/lamaran/{id}', [LamaranController::class, 'destroy'])->name('lamaran.destroy');
});
