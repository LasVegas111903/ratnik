@extends('layouts.admin')
@section('content')
	<span class="eyebrow">
		CONTROL / OVERVIEW
	</span>
	<h1>
		Панель управления
	</h1>
	<div class="stats-grid">
		@foreach(['Товары'=>$products,'Заказы'=>$orders,'Категории'=>$categories,'Отзывы'=>$reviews] as $label=>$value)
			<div class="stat-card">
				<small>
					{{ $label }}
				</small>
				<strong>
					{{ $value }}
				</strong>
			</div>
		@endforeach
	</div>
	<div class="admin-panel">
		<h2>
			Последние заказы
		</h2>
		<table>
			<tr>
				<th>
					№
				</th>
				<th>
					Покупатель
				</th>
				<th>
					Сумма
				</th>
				<th>
					Статус
				</th>
				<th>
				</th>
			</tr>
			@foreach($latestOrders as $order)
				<tr>
					<td>
						#
						{{ $order->id }}
					</td>
					<td>
						{{ $order->customer_name }}
					</td>
					<td>
						{{ number_format($order->total_price,0,',',' ') }}
						₽
					</td>
					<td>
						{{ $order->order_status_label }}
					</td>
					<td>
						<a href="{{ route('admin.orders.show',$order) }}">
							Открыть
						</a>
					</td>
				</tr>
			@endforeach
		</table>
	</div>
@endsection
