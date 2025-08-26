<?php

use Illuminate\Support\Facades\Route;

// Load API routes with prefix and middleware
Route::prefix('api')
    ->middleware('api')
    ->group(base_path('routes/api.php'));

// Only match non-api routes
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '^(?!api/).*');
