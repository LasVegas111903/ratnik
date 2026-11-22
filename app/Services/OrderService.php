<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /** Подтверждает имитацию оплаты и списывает остатки атомарно. */
    public function pay(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->payment_status === 'paid') {
                // Повторный запрос оплаты не должен повторно списывать остатки.
                return $lockedOrder->fresh('items');
            }
            if ($lockedOrder->order_status === 'cancelled' || $lockedOrder->payment_status === 'failed') {
                throw ValidationException::withMessages(['payment' => 'Нельзя оплатить отменённый заказ.']);
            }

            $products = Product::whereIn('id', $lockedOrder->items->pluck('product_id'))
                ->lockForUpdate()->get()->keyBy('id');

            foreach ($lockedOrder->items as $item) {
                $product = $products->get($item->product_id);
                if (!$product || !$product->is_active || $product->quantity < $item->quantity) {
                    $lockedOrder->update(['payment_status' => 'failed', 'order_status' => 'cancelled']);
                    return $lockedOrder->fresh('items');
                }
            }

            foreach ($lockedOrder->items as $item) {
                $products->get($item->product_id)->decrement('quantity', $item->quantity);
            }

            $lockedOrder->update(['payment_status' => 'paid', 'order_status' => 'processing']);
            return $lockedOrder->fresh('items');
        });
    }

    /** Отменяет заказ. Остатки оплаченного заказа возвращаются ровно один раз. */
    public function cancel(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $lockedOrder = Order::with('items')->lockForUpdate()->findOrFail($order->id);
            if ($lockedOrder->order_status === 'cancelled') {
                throw ValidationException::withMessages(['order' => 'Заказ уже отменён.']);
            }
            if ($lockedOrder->order_status === 'completed') {
                throw ValidationException::withMessages(['order' => 'Завершённый заказ нельзя отменить.']);
            }

            if ($lockedOrder->payment_status === 'paid') {
                $products = Product::whereIn('id', $lockedOrder->items->pluck('product_id'))
                    ->lockForUpdate()->get()->keyBy('id');
                foreach ($lockedOrder->items as $item) {
                    if ($products->has($item->product_id)) {
                        $products->get($item->product_id)->increment('quantity', $item->quantity);
                    }
                }
            }

            $lockedOrder->update(['order_status' => 'cancelled']);
            return $lockedOrder->fresh('items');
        });
    }
}
