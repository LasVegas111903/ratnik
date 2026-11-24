@extends('layouts.app')
@section('title', 'Оплата заказа — Ратник')
@section('content')
	<div class="page-heading">
		<span class="eyebrow">
			RATNIK / PAYMENT SIMULATION
		</span>
		<h1>
			Заказ №
			{{ $order->id }}
		</h1>
		<p>
			Подтверждение демонстрационной оплаты.
		</p>
	</div>
	<div class="payment-panel">
		<div class="summary-line">
			<span>
				Сумма заказа
			</span>
			<strong>
				{{ number_format($order->total_price, 0, ',', ' ') }}
				₽
			</strong>
		</div>
		<div class="summary-line">
			<span>
				Статус оплаты
			</span>
			<b>
				{{ $order->payment_status_label }}
			</b>
		</div>
		<ul>
			@foreach ($order->items as $item)
				<li>
					{{ $item->product_name }}
					×
					{{ $item->quantity }}
					—
					{{ number_format($item->price * $item->quantity, 0, ',', ' ') }}
					₽
				</li>
			@endforeach
		</ul>
		@if ($order->delivery_method === 'pickup')
			<div class="pickup-note">
				<b>
					Самовывоз:
				</b>
				{{ $order->pickup_address }}
				@if ($order->pickup_instructions)
					<p>
						{{ $order->pickup_instructions }}
					</p>
				@endif
			</div>
		@endif
		@if ($order->payment_status !== 'paid' && $order->order_status !== 'cancelled')
			<form method="POST" action="{{ route('orders.pay', $order) }}">
				@csrf
				<button class="btn full" type="submit">
					Подтвердить имитацию оплаты
				</button>
			</form>
		@else
			<p>
				Этот заказ уже обработан.
			</p>
		@endif
	</div>
@endsection
