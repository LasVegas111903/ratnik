@extends('layouts.admin')
@section('content')
	<span class="eyebrow">
		SALES / ORDER #
		{{ $order->id }}
	</span>
	<h1>
		Заказ №
		{{ $order->id }}
	</h1>
	<div class="admin-panel">
		<p>
			<b>
				Покупатель:
			</b>
			{{ $order->customer_name }}
			·
			{{ $order->customer_email }}
			·
			{{ $order->customer_phone }}
		</p>
		<p>
			<b>
				Получение:
			</b>
			{{ $order->delivery_method==='pickup'?'Самовывоз':'Доставка' }}
		</p>
		<p>
			<b>
				Адрес:
			</b>
			{{ $order->pickup_address ?: $order->delivery_address }}
		</p>
		@if($order->pickup_instructions)
			<p>
				<b>
					Инструкции самовывоза:
				</b>
				{{ $order->pickup_instructions }}
			</p>
		@endif
		<p>
			<b>
				Оплата:
			</b>
			{{ $order->payment_status_label }}
			·
			<b>
				Статус:
			</b>
			{{ $order->order_status_label }}
		</p>
		<table>
			<tr>
				<th>
					Товар
				</th>
				<th>
					Цена
				</th>
				<th>
					Количество
				</th>
				<th>
					Сумма
				</th>
			</tr>
			@foreach($order->items as $i)
				<tr>
					<td>
						{{ $i->product_name }}
					</td>
					<td>
						{{ $i->price }}
						₽
					</td>
					<td>
						{{ $i->quantity }}
					</td>
					<td>
						{{ number_format($i->price*$i->quantity,0,',',' ') }}
						₽
					</td>
				</tr>
			@endforeach
		</table>
		<h2>
			Итого:
			{{ number_format($order->total_price,0,',',' ') }}
			₽
		</h2>
		@if($order->order_status!=='cancelled'&&$order->order_status!=='completed')
			<form method="post" action="{{ route('admin.orders.status',$order) }}" class="form-row">
				@csrf
				@method('PATCH')
				<select name="order_status">
					<option value="processing">
						В обработке
					</option>
					<option value="completed">
						Завершён
					</option>
					<option value="cancelled">
						Отменить заказ
					</option>
				</select>
				<button class="btn">
					Изменить статус
				</button>
			</form>
		@endif
	</div>
@endsection
