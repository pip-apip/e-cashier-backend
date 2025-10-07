<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\CategoryMenusController;
use App\Http\Controllers\Api\MenusController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\DetailTransactionController;
use App\Http\Controllers\Api\LayoutsTableController;

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/table-booked', [DashboardController::class, 'tableBooked']);

Route::get('/category-menus', [CategoryMenusController::class, 'getAll']);
Route::get('/category-menus-group', [CategoryMenusController::class, 'getGroup']);
Route::get('/category-menus-type', [CategoryMenusController::class, 'getType']);
Route::post('/category-menus', [CategoryMenusController::class, 'store']);
Route::get('/category-menus/{id}', [CategoryMenusController::class, 'show']);
Route::patch('/category-menus/{id}', [CategoryMenusController::class, 'update']);
Route::delete('/category-menus/{id}', [CategoryMenusController::class, 'destroy']);

Route::get('/menus', [MenusController::class, 'getAll']);
Route::get('/menus/group', [MenusController::class, 'getMenusGroup']);
Route::post('/menus', [MenusController::class, 'store']);
Route::get('/menus/{id}', [MenusController::class, 'show']);
Route::patch('/menus/{id}', [MenusController::class, 'update']);
Route::delete('/menus/{id}', [MenusController::class, 'destroy']);

Route::get('/transactions', [TransactionController::class, 'index']);
Route::get('/transactions/today', [TransactionController::class, 'indexToday']);
Route::get('/transactions/tableBooked', [TransactionController::class, 'tableBooked']);
Route::get('/transactions/generateTransactionId', [TransactionController::class, 'create']);
Route::post('/transactions', [TransactionController::class, 'store']);
Route::get('/transactions/search', [TransactionController::class, 'search']);
Route::get('/transactions/{id}', [TransactionController::class, 'show']);
Route::patch('/transactions/{id}', [TransactionController::class, 'update']);
Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);

Route::get('/detail-transactions', [DetailTransactionController::class, 'index']);
Route::post('/detail-transactions', [DetailTransactionController::class, 'store']);
Route::get('/detail-transactions/search', [DetailTransactionController::class, 'search']);
Route::get('/detail-transactions/{id}', [DetailTransactionController::class, 'show']);
Route::patch('/detail-transactions/{id}', [DetailTransactionController::class, 'update']);
Route::delete('/detail-transactions/{id}', [DetailTransactionController::class, 'destroy']);

Route::get('/layouts-table/{id}', [LayoutsTableController::class, 'getById']);
Route::post('/layouts-table', [LayoutsTableController::class, 'store']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
