<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\Category;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->paginate(10);
        $categories = Category::all();
        return view('admin.subcategory.index', compact('subcategories', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'subcategory' => 'required',
        ]);

        Subcategory::create([
            'categoryid' => $request->category,
            'subcategory' => $request->subcategory,
        ]);

        return redirect()->route('admin.subcategory.index')->with('success', 'SubCategory Created !!');
    }

    public function edit($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::all();
        return view('admin.subcategory.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category' => 'required',
            'subcategory' => 'required',
        ]);

        $subcategory = Subcategory::findOrFail($id);
        $subcategory->update([
            'categoryid' => $request->category,
            'subcategory' => $request->subcategory,
        ]);

        return redirect()->route('admin.subcategory.index')->with('success', 'SubCategory Updated !!');
    }

    public function destroy($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();

        return redirect()->route('admin.subcategory.index')->with('success', 'SubCategory deleted !!');
    }
}
