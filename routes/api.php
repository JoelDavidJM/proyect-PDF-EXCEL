<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\cars\Controller\BrandController;
use App\Http\cars\Controller\PriceController;
use App\Http\cars\Controller\WarrantyController;
use App\Http\cars\Controller\CodeController;

use App\Http\cars2\Controller\ApiCarController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/brands', [BrandController::class, 'store']);
Route::post('/prices', [PriceController::class, 'store']);
Route::post('/warranties', [WarrantyController::class, 'store']);
Route::post('/codes', [CodeController::class, 'store']);

Route::get('/cars/{var}', [ApiCarController::class, 'show']);
Route::get('/carsEdit/{var}', [ApiCarController::class, 'edit']);
