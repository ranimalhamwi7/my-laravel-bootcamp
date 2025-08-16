<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Category::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
          return category::create([
        "name"=>$request->name,
        "text"=>$request->text
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
         $validated = $request->validate([
            'name' => 'required|string|unique:categories,name,' . $category->id . '|max:255',
         ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Request $id)
    {
        return Category::where('id',$id)->delete();
    }
}
