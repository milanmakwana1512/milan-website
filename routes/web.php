<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [WebsiteController::class, 'home']);
Route::get('/about', [WebsiteController::class, 'about']);
Route::get('/premium', [WebsiteController::class, 'premium']);
Route::get('/resources', [WebsiteController::class, 'resources']);
Route::get('/contact', [WebsiteController::class, 'contact']);
Route::get('/register', [WebsiteController::class, 'register']);
Route::get('/login', [WebsiteController::class, 'login']);
Route::post('/contact_submit', [WebsiteController::class, 'contact_submit']);
Route::post('/register_submit', [WebsiteController::class, 'register_submit']);