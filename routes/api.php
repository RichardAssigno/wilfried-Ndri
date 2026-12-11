<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CommandeController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\ModeleController;
use Illuminate\Support\Facades\Route;

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/modeles', [ModeleController::class, 'index']);
Route::get('/modeles/{slug}', [ModeleController::class, 'show']);
Route::post('/commandes', [CommandeController::class, 'store'])->middleware('throttle:20,1');
Route::post('/contacts', [ContactController::class, 'store'])->middleware('throttle:10,1');
Route::get('/temoignages', [ContentController::class, 'temoignages']);
Route::get('/settings', [ContentController::class, 'settings']);
Route::get('/about-sections', [ContentController::class, 'aboutSections']);
Route::get('/awards', [ContentController::class, 'awards']);
Route::get('/stylistes', [ContentController::class, 'stylistes']);
