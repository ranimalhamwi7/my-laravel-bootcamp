<?php

use App\Http\Controllers\PostController;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Load Function:
    // $posts = Post::all();
    // $posts->load(["user"]);
    // foreach ($posts as $post) {
    //     echo "User: {$post->user->name} Post: {$post->title} <br/>";
    // }

    // With function:
    // $posts = Post::with(["user"])->get();
    // foreach ($posts as $post) {
    //     echo "User: {$post->user->name} Post: {$post->title} <br/>";
    // }

    // lazy loading (n+1 problem)
    // $posts = Post::all();
    // foreach ($posts as $post) {
    //     echo "User: {$post->user->name} Post: {$post->title} <br/>";
    // }

    $users = User::all();
    foreach ($users as $user) {
        echo '' . $user->id . ' ' . $user->name . ' ' . $user->age . "<br/>";
    }

    //->pluck('content');
    // return view('welcome');
});
Route::get("/users", [UserController::class, "index"]);  
Route::post("/users", [UserController::class, "store"]);
 Route::put("/users", [UserController::class, "update"]);
Route::delete("/users", [UserController::class, "destroy"]);
Route::get("/categories", [CategoryController::class, "index"]);
  Route::post("/categories", [CategoryController::class, "store"]);
  Route::put('/categories/{category}', [CategoryController::class, 'update']);
  Route::delete("/categories", [CategoryController::class, "destroy"]);
  Route::get("/posts", [PostController::class, "index"]);
Route::post("/posts", [PostController::class, "store"]);
Route::put("/posts", [PostController::class, "update"]);
Route::delete("/posts", [PostController::class, "destroy"]);
