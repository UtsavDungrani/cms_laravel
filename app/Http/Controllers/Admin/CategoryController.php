<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Session;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(10);
        return view('admin.category.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'description' => 'required',
        ]);

        Category::create([
            'categoryName' => $request->category,
            'categoryDescription' => $request->description,
        ]);

        return redirect()->route('admin.category.index')->with('success', 'Category Created !!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category' => 'required',
            'description' => 'required',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'categoryName' => $request->category,
            'categoryDescription' => $request->description,
        ]);

        return redirect()->route('admin.category.index')->with('success', 'Category Updated !!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.category.index')->with('success', 'Category deleted !!');
    }
}
