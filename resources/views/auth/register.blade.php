@extends('layouts.app')
@section('title','Регистрация — Ратник')
@section('content')
	<div class="auth-wrap">
		<form method="post" action="{{ route('register.store') }}" class="form-panel auth-card">
			@csrf
			<span class="eyebrow">
				RATNIK / NEW ACCOUNT
			</span>
			<h1>
				Регистрация
			</h1>
			<label>
				Имя
				<input name="name" value="{{ old('name') }}" required>
			</label>
			<label>
				Email
				<input type="email" name="email" value="{{ old('email') }}" required>
			</label>
			<label>
				Телефон
				<input name="phone" value="{{ old('phone') }}">
			</label>
			<label>
				Пароль
				<input type="password" name="password" required>
			</label>
			<label>
				Повторите пароль
				<input type="password" name="password_confirmation" required>
			</label>
			<button class="btn full">
				Создать аккаунт
			</button>
			<p>
				Уже зарегистрированы?
				<a href="{{ route('login') }}">
					Войти
				</a>
			</p>
		</form>
	</div>
@endsection
