@extends('layouts.app')
@section('title','Личный кабинет — Ратник')
@section('content')
	<div class="page-heading">
		<span class="eyebrow">
			RATNIK / ACCOUNT
		</span>
		<h1>
			Личный кабинет
		</h1>
	</div>
	<div class="profile-grid">
		<form method="post" action="{{ route('profile.update') }}" class="form-panel">
			@csrf
			@method('PUT')
			<h2>
				Мои данные
			</h2>
			<label>
				Имя
				<input name="name" value="{{ auth()->user()->name }}" required>
			</label>
			<label>
				Email
				<input name="email" type="email" value="{{ auth()->user()->email }}" required>
			</label>
			<label>
				Телефон
				<input name="phone" value="{{ auth()->user()->phone }}">
			</label>
			<button class="btn">
				Сохранить
			</button>
		</form>
		<form method="post" action="{{ route('profile.password') }}" class="form-panel">
			@csrf
			@method('PUT')
			<h2>
				Смена пароля
			</h2>
			<label>
				Текущий пароль
				<input type="password" name="current_password" required>
			</label>
			<label>
				Новый пароль
				<input type="password" name="password" required>
			</label>
			<label>
				Повтор нового пароля
				<input type="password" name="password_confirmation" required>
			</label>
			<button class="btn">
				Изменить пароль
			</button>
		</form>
		<div class="form-panel">
			<h2>
				История заказов
			</h2>
			@forelse($orders as $order)
				<div class="order-mini">
					<b>
						Заказ №
						{{ $order->id }}
					</b>
					<span>
						{{ number_format($order->total_price,0,',',' ') }}
						₽
					</span>
					<small>
						{{ $order->created_at->format('d.m.Y') }}
						·
						{{ $order->order_status_label }}
					</small>
					@if($order->payment_status==='pending')
						<a class="text-link" href="{{ route('orders.payment',$order) }}">
							Перейти к оплате
						</a>
					@endif
				</div>
			@empty
				<p>
					Заказов пока нет.
				</p>
			@endforelse
			{{ $orders->links() }}
		</div>
	</div>
@endsection
