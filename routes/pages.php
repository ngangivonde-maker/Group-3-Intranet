<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->get('/guide', function () {
    return view('pages.guide');
})->name('guide');
