@extends('layouts.admin')
@section('content')
	<span class="eyebrow">
		SALES / ORDERS
	</span>
	<h1>
		Заказы
	</h1>
	<div class="admin-panel">
		<table>
			<tr>
				<th>
					Номер
				</th>
				<th>
					Покупатель
				</th>
				<th>
					Телефон
				</th>
				<th>
					Сумма
				</th>
				<th>
					Оплата
				</th>
				<th>
					Статус
				</th>
				<th>
				</th>
			</tr>
			@foreach($orders as $o)
				<tr>
					<td>
						#
						{{ $o->id }}
					</td>
					<td>
						{{ $o->customer_name }}
					</td>
					<td>
						{{ $o->customer_phone }}
					</td>
					<td>
						{{ number_format($o->total_price,0,',',' ') }}
						₽
					</td>
					<td>
						{{ $o->payment_status_label }}
					</td>
					<td>
						{{ $o->order_status_label }}
					</td>
					<td>
						<a href="{{ route('admin.orders.show',$o) }}">
							Подробнее
						</a>
					</td>
				</tr>
			@endforeach
		</table>
		{{ $orders->links() }}
	</div>
@endsection
