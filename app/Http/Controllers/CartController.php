<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function items()
    {
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->where('quantity', '>', 0)
            ->get()
            ->keyBy('id');

        $validCart = [];
        $items = collect($cart)->map(function ($quantity, $id) use ($products, &$validCart) {
            $product = $products->get($id);
            $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

            if (!$product || $quantity === false || $quantity < 1) {
                return null;
            }

            // Stock may change while the product is in the session cart.
            $quantity = min($quantity, $product->quantity);
            $validCart[$product->id] = $quantity;

            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => (float) $product->price * $quantity,
            ];
        })->filter();

        if ($validCart !== $cart) {
            session(['cart' => $validCart]);
        }

        return $items;
    }

    public function index()
    {
        $items = $this->items();

        return view('cart.index', [
            'items' => $items,
            'total' => $items->sum('subtotal'),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);

        $cart = session('cart', []);
        $quantity = (int) ($cart[$product->id] ?? 0) + (int) ($data['quantity'] ?? 1);

        if ($quantity > $product->quantity || $product->quantity < 1) {
            return back()->withErrors(['cart' => 'Недостаточно товара на складе.']);
        }

        $cart[$product->id] = $quantity;
        session(['cart' => $cart]);

        return back()->with('success', 'Товар добавлен в корзину.');
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        if ($data['quantity'] > $product->quantity || $product->quantity < 1) {
            return back()->withErrors(['cart' => 'На складе недостаточно товара.']);
        }

        $cart = session('cart', []);
        $cart[$product->id] = $data['quantity'];
        session(['cart' => $cart]);

        return back()->with('success', 'Корзина обновлена.');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Товар удалён.');
    }
}
