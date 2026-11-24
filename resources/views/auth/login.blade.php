@extends('layouts.app')
@section('title','Вход — Ратник')
@section('content')
	<div class="auth-wrap">
		<form method="post" action="{{ route('login.store') }}" class="form-panel auth-card">
			@csrf
			<span class="eyebrow">
				RATNIK / ACCESS
			</span>
			<h1>
				Вход
			</h1>
			<label>
				Email
				<input type="email" name="email" value="{{ old('email') }}" required autofocus>
			</label>
			<label>
				Пароль
				<input type="password" name="password" required>
			</label>
			<label class="radio-line">
				<input type="checkbox" name="remember" value="1">
				Запомнить меня
			</label>
			<button class="btn full">
				Войти
			</button>
			<p>
				Нет аккаунта?
				<a href="{{ route('register') }}">
					Зарегистрироваться
				</a>
			</p>
		</form>
	</div>
@endsection
