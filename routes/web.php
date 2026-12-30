<?php

use App\Http\Controllers\BonafideController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('bonafide.index'));

// index, create, store, show, edit, update, destroy
Route::resource('bonafide', BonafideController::class)
    ->parameters(['bonafide' => 'bonafide']);
