<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post("/login", [AuthController::class, "login"]);
Route::post("/registration", [AuthController::class, "register"]);

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware("role:admin")->group(function () {
        Route::apiResources([
            "users" => UserController::class,
        ]);
    });
    Route::post("/logout", [AuthController::class, "logout"]);
});


Route::name('api.')->group(function () {
    Route::apiResources([
        "products" => ProductController::class,
        "users" => UserController::class,
    ]);
});
