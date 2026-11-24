<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('products')
                ->orderBy('name')
                ->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|alpha_dash|max:100|unique:categories,code',
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($data);

        return back()->with('success', 'Категория добавлена.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'code' => [
                'required',
                'alpha_dash',
                'max:100',
                Rule::unique('categories')->ignore($category->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id),
            ],
            'description' => 'nullable|string',
        ]);

        $category->update($data);

        return back()->with('success', 'Категория обновлена.');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors([
                'category' => 'Нельзя удалить категорию, в которой есть товары.',
            ]);
        }

        $category->delete();

        return back()->with('success', 'Категория удалена.');
    }
}
