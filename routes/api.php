<?php

use App\Http\Controllers\API\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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


Route::post('register', [ApiController::class, 'register']);
Route::post('login', [ApiController::class, 'login']);
Route::post('logout', [ApiController::class, 'logout'])->middleware('auth:sanctum');
Route::get('me', [ApiController::class, 'me'])->middleware('auth:sanctum');
Route::post('updateUser', [ApiController::class, 'updateUser'])->middleware('auth:sanctum');

Route::get('department', [ApiController::class, 'department']);
Route::get('product/{id}', [ApiController::class, 'product']);
Route::get('showProduct/{id}', [ApiController::class, 'showProduct']);


Route::get('favorite', [ApiController::class, 'favorite'])->middleware('auth:sanctum');
Route::get('deleteFavorite/{id}', [ApiController::class, 'deleteFavorite'])->middleware('auth:sanctum');
Route::post('storeFavorite/{product_id}', [ApiController::class, 'storeFavorite'])->middleware('auth:sanctum');


Route::get('evaluation', [ApiController::class, 'evaluation'])->middleware('auth:sanctum');
Route::get('deleteEvaluation/{id}', [ApiController::class, 'deleteEvaluation'])->middleware('auth:sanctum');
Route::post('storeEvaluation/{product_id}', [ApiController::class, 'storeEvaluation'])->middleware('auth:sanctum');


Route::post('storeOrder', [ApiController::class, 'storeOrder'])->middleware('auth:sanctum');
Route::get('getOrder', [ApiController::class, 'getOrder'])->middleware('auth:sanctum');
