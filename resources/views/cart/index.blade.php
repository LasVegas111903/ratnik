@extends('layouts.app')
@section('title','Корзина — Ратник')
@section('content')
	<div class="page-heading">
		<span class="eyebrow">
			RATNIK / ORDER
		</span>
		<h1>
			Корзина
		</h1>
	</div>
	@if($items->isEmpty())
		<div class="empty-state">
			<h2>
				Корзина пока пуста
			</h2>
			<p>
				Добавь товары из каталога.
			</p>
			<a class="btn" href="{{ route('catalog.index') }}">
				В каталог
			</a>
		</div>
	@else
		<div class="cart-layout">
			<div class="cart-list">
				@foreach($items as $row)
					<article class="cart-row">
						<div class="cart-thumb">
							Р
						</div>
						<div class="cart-product">
							<b>
								{{ $row['product']->name }}
							</b>
							<small>
								{{ number_format($row['product']->price,0,',',' ') }}
								₽ / шт.
							</small>
						</div>
						<form method="post" action="{{ route('cart.update',$row['product']) }}" class="quantity-form">
							@csrf
							@method('PATCH')
							<input type="number" name="quantity" min="1" max="{{ $row['product']->quantity }}" value="{{ $row['quantity'] }}">
							<button class="text-link">
								Обновить
							</button>
						</form>
						<b>
							{{ number_format($row['subtotal'],0,',',' ') }}
							₽
						</b>
						<form method="post" action="{{ route('cart.remove',$row['product']) }}">
							@csrf
							@method('DELETE')
							<button class="remove">
								×
							</button>
						</form>
					</article>
				@endforeach
			</div>
			<aside class="summary">
				<span>
					ИТОГО
				</span>
				<strong>
					{{ number_format($total,0,',',' ') }}
					₽
				</strong>
				<p>
					Стоимость доставки уточняется при оформлении.
				</p>
				<a class="btn full" href="{{ route('checkout.index') }}">
					Оформить заказ
				</a>
			</aside>
		</div>
	@endif
@endsection
