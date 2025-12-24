<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    //
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', ['categories' => $categories]);
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        // step 1: validated data is valid
        $validated = $request->validate([
            'name' => 'required|max:255',
        ]);
        // step 2: write logic for save to data
        $category = new Category();
        $category->name = $request->name;
        $category->save();

        //step 3: redirect or respanse end user
        //  redirect to route
        return redirect()->route('admin.category.index');
    }

    public function edit($id)
    {
        $category = Category::findOrfail($id);
        return view('admin.category.edit', ['category' => $category]);
    }

    public function update(Request $request, $id)
    {
         $validated = $request->validate([
            'name' => 'required|max:255',
        ]);
        
        $category = Category::findOrfail($id);
        $category->name = $request->name;
        $category->save();

        // redirect to route
        return redirect()->route('admin.category.index');
    }

    public function delete(Request $request, $id)
    {
        $category = Category::findOrfail($id);
        $category->delete();

        // redirect to route
        return redirect()->route('admin.category.index');
    }
}
