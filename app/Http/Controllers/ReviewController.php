<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'author_name' => 'required|string|max:255',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string|min:5|max:3000',
        ]);

        Review::create([
            ...$data,
            'product_id' => $product->id,
            'user_id' => auth()->id(),
        ]);

        return back()->with('success', 'Спасибо! Отзыв опубликован.');
    }
}
