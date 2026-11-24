@extends('layouts.app')
@section('title','Оформление заказа — Ратник')
@section('content')
	<div class="page-heading">
		<span class="eyebrow">
			RATNIK / CHECKOUT
		</span>
		<h1>
			Оформление заказа
		</h1>
	</div>
	<form method="post" action="{{ route('checkout.store') }}" class="checkout-form">
		@csrf
		<div class="form-panel">
			<h2>
				Контактные данные
			</h2>
			<label>
				Имя и фамилия
				<input name="customer_name" value="{{ old('customer_name',auth()->user()->name??'') }}" required>
			</label>
			<div class="form-row">
				<label>
					Email
					<input type="email" name="customer_email" value="{{ old('customer_email',auth()->user()->email??'') }}" required>
				</label>
				<label>
					Телефон
					<input name="customer_phone" value="{{ old('customer_phone',auth()->user()->phone??'') }}" required>
				</label>
			</div>
		</div>
		<div class="form-panel">
			<h2>
				Получение заказа
			</h2>
			<label class="radio-line">
				<input type="radio" name="delivery_method" value="delivery" checked>
				Доставка
			</label>
			<label>
				Адрес доставки
				<textarea name="delivery_address" rows="3" placeholder="Город, улица, дом, квартира"></textarea>
			</label>
			<label class="radio-line">
				<input type="radio" name="delivery_method" value="pickup">
				Самовывоз
			</label>
			<div class="pickup-note">
				<b>
					Адрес самовывоза:
				</b>
				<br>
				{{ $settings->pickup_address }}
				@if($settings->pickup_instructions)
					<br>
					{{ $settings->pickup_instructions }}
				@endif
			</div>
		</div>
		<div class="form-panel">
			<p>
				Оплата будет имитирована внутри учебного приложения. Реальные банковские операции не выполняются.
			</p>
			<button class="btn">
				Создать заказ
			</button>
		</div>
	</form>
@endsection
