<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;

class PaymentController extends Controller
{
    public function pay(Order $order, OrderService $service)
    {
        if ($order->user_id) {
            abort_unless(auth()->id() === $order->user_id, 403);
        } else {
            abort_unless(session()->has('guest_order_'.$order->id), 403);
        }

        $order = $service->pay($order);

        if ($order->payment_status !== 'paid') {
            return redirect()->route('orders.payment', $order)
                ->withErrors(['payment' => 'Оплата не прошла: проверьте наличие товаров.']);
        }

        return view('checkout.success', [
            'order' => $order->load('items'),
        ]);
    }
}
