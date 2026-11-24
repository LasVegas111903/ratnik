@extends('layouts.app')
@section('title','Заказ оплачен — Ратник')
@section('content')
	<div class="success-page">
		<div class="success-icon">
			✓
		</div>
		<span class="eyebrow">
			RATNIK / CONFIRMED
		</span>
		<h1>
			Заказ принят
		</h1>
		<p>
			Заказ №
			{{ $order->id }}
			успешно оплачен в демонстрационном режиме.
		</p>
		<p>
			Сумма:
			<b>
				{{ number_format($order->total_price,0,',',' ') }}
				₽
			</b>
		</p>
		<a class="btn" href="{{ route('catalog.index') }}">
			Вернуться в каталог
		</a>
	</div>
@endsection
