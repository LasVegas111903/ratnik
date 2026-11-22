<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100|exists:categories,code',
            'min' => 'nullable|numeric|min:0|max:99999999',
            'max' => 'nullable|numeric|min:0|max:99999999',
            'available' => 'nullable|boolean',
            'sort' => 'nullable|in:new,price_asc,price_desc,name',
        ]);

        $query = Product::with('category')->where('is_active', true);

        if (!empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        if (!empty($filters['category'])) {
            $query->whereHas('category', function ($builder) use ($filters) {
                $builder->where('code', $filters['category']);
            });
        }

        if (isset($filters['min'])) {
            $query->where('price', '>=', $filters['min']);
        }

        if (isset($filters['max'])) {
            $query->where('price', '<=', $filters['max']);
        }

        if ($request->boolean('available')) {
            $query->where('quantity', '>', 0);
        }

        $sort = $filters['sort'] ?? 'new';
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        return view('catalog.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('catalog.show', [
            'product' => $product->load('category'),
            'reviews' => $product->reviews()->latest()->paginate(10),
        ]);
    }
}
