<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'categories' => Category::withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])->orderBy('name')->get(),
            'products' => Product::with('category')
                ->where('is_active', true)
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
