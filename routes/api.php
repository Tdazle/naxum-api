<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContactController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->group(function () {
    // Contact form submission
    Route::post('/contact', [ContactController::class, 'store']);
    
    // Get all contacts (protected route - you might want to add authentication)
    Route::get('/contacts', [ContactController::class, 'index']);
});
