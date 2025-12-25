<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('login', [UserController::class, "login"])->name("login");

Route::name('web.')->group(function () {
    Route::resources([
        "products" => ProductController::class,
        "users" => UserController::class,
    ]);
});
