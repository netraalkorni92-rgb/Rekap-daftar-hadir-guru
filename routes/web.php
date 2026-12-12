<?php

use App\Http\Controllers\RekapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RekapController::class, 'index'])->name('rekap.index');
Route::get('/api/rekap/{nbm}', [RekapController::class, 'data'])
    ->where('nbm', '[0-9]{1,10}')->name('rekap.data');
