<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\EmployeeController;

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

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/customer/login', [AuthController::class, 'customerLogin']);


Route::middleware('auth:api')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/admin/dashboard', function () {
        Gate::authorize('admin-only');
        return response()->json(['message' => 'Welcome Admin']);
    });

    Route::get('/tasks/overview', function () {
        Gate::authorize('access-task-module');
        return response()->json(['message' => 'Task overview']);
    });

    Route::apiResource('tasks', TaskController::class);

    Route::apiResource('events', EventController::class);
    Route::get('calendar/events', [EventController::class, 'calendar']);

    Route::get('/employees', [EmployeeController::class, 'index']);
});

Route::middleware(['auth:customer', 'customer.guard'])->group(function () {
    Route::get('/customer/profile', function () {
        return response()->json([
            'message' => 'Customer profile',
            'user' => auth()->guard('customer')->user()
        ]);
    });
});


