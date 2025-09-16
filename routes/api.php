<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\MessageController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// مسار لجلب جميع الخدمات
Route::get('/services', [ApiController::class, 'getServices']);

// مسار لجلب جميع المشاريع
Route::get('/portfolios', [ApiController::class, 'getPortfolios']);

// مسار لإرسال رسالة من المستخدم
Route::post('/messages', [MessageController::class, 'store']);
