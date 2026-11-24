<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        if (empty(session('cart', []))) {
            return redirect()->route('cart.index');
        }

        return view('checkout.index', [
            'settings' => StoreSetting::current(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:30',
            'delivery_method' => 'required|in:delivery,pickup',
            'delivery_address' => 'required_if:delivery_method,delivery|nullable|string|max:2000',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $order = DB::transaction(function () use ($cart, $data) {
            $products = Product::query()
                ->whereIn('id', array_keys($cart))
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;

            foreach ($cart as $id => $quantity) {
                $product = $products->get($id);

                if (! $product || $quantity < 1 || $product->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Один из товаров закончился или его остатка недостаточно.',
                    ]);
                }

                $total += (float) $product->price * $quantity;
            }

            $settings = StoreSetting::current();

            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'delivery_method' => $data['delivery_method'],
                'delivery_address' => $data['delivery_method'] === 'delivery'
                    ? $data['delivery_address']
                    : null,
                'pickup_address' => $data['delivery_method'] === 'pickup'
                    ? $settings->pickup_address
                    : null,
                'pickup_instructions' => $data['delivery_method'] === 'pickup'
                    ? $settings->pickup_instructions
                    : null,
                'total_price' => $total,
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]);

            foreach ($cart as $id => $quantity) {
                $product = $products->get($id);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        if (! auth()->check()) {
            session(['guest_order_'.$order->id => true]);
        }

        return redirect()
            ->route('orders.payment', $order)
            ->with('success', 'Заказ создан. Осталось подтвердить оплату.');
    }

    public function payment(Order $order)
    {
        $this->ensureOwner($order);

        return view('checkout.payment', [
            'order' => $order->load('items'),
        ]);
    }

    private function ensureOwner(Order $order): void
    {
        if ($order->user_id) {
            abort_unless(auth()->id() === $order->user_id, 403);

            return;
        }

        abort_unless(session()->has('guest_order_'.$order->id), 403);
    }
}
