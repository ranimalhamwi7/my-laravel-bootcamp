<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get("/posts", [PostController::class, "index"]);
Route::post("/posts", [PostController::class, "store"]);
Route::put("/posts/{id}", [PostController::class, "update"]);

Route::get('/user', function (Request $request) {
     Route::get("/user", [PostController::class, "index"]);
    return $request->user();
       Route::post("/users", [UostController::class, "create"]);
})->middleware('auth:sanctum');
