<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;


class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);


        Category::create($request->all());
        return redirect()->route('categories.index')->with('message', 'Category created successfully!');


    }

    public function edit($id)
    {
        $category = Category::find($id);
        return view('categories.edit', compact('category'));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        $category = Category::find($id);
        $category->update($request->all());

        return redirect()->route('categories.index')->with('message', 'Category updated successfully!');
    }


    public function destroy($id)
    {
        $category = Category::find($id);

        if ($category->activities()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Cannot delete a category with activities!');

        }

        $category->delete();

        return redirect()->route('categories.index')->with('message', 'Category deleted successfully!');


    }
}