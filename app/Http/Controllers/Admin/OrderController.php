<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->filled('status')) {
            $request->validate(['status' => 'in:pending,processing,completed,cancelled']);
            $query->where('order_status', $request->status);
        }

        return view('admin.orders.index', [
            'orders' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', [
            'order' => $order->load('items'),
        ]);
    }

    public function status(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate([
            'order_status' => 'required|in:processing,completed,cancelled',
        ]);

        if ($data['order_status'] === 'cancelled') {
            $service->cancel($order);
        } else {
            if ($order->payment_status !== 'paid') {
                return back()->withErrors(['order' => 'Нельзя обрабатывать неоплаченный заказ.']);
            }

            if ($order->order_status === 'cancelled') {
                return back()->withErrors(['order' => 'Отменённый заказ нельзя вернуть в работу.']);
            }

            if ($order->order_status === 'completed' && $data['order_status'] === 'processing') {
                return back()->withErrors(['order' => 'Завершённый заказ нельзя вернуть в обработку.']);
            }

            $order->update(['order_status' => $data['order_status']]);
        }

        return back()->with('success', 'Статус заказа обновлён.');
    }
}
