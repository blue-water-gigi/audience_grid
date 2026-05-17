<?php

use App\Http\Controllers\ContactController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/events', [ContactController::class, 'store']);
