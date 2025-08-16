<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return Post::with('categories')->get();
    }

    public function store(Request $request)
    {
         $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $post = Post::create($validated);
        $post->categories()->sync($validated['categories']);

        return response()->json($post->load('categories'), 201);
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'body'  => 'sometimes|string',
            'categories' => 'sometimes|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $post->update(collect($validated)->except('categories')->toArray());

        if (isset($validated['categories'])) {
            $post->categories()->sync($validated['categories']);
        }

        return response()->json($post->load('categories'));
    }
    public function delete(Post $post)
    {
        $post->delete();
    }
}

