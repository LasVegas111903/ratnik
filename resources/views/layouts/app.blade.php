<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>
			@yield('title', 'Ратник — магазин игрушек')
		</title>
		<link rel="stylesheet" href="{{ asset('css/ratnik.css') }}">
	</head>
	<body>
		<div class="site-shell">
			<div class="topline">
				МАГАЗИН ИГРУШЕК «РАТНИК»
				<span>
					ИГРА. ВООБРАЖЕНИЕ. ДЕЙСТВИЕ.
				</span>
			</div>
			<header class="header">
				<a class="logo" href="{{ route('home') }}">
					<span class="logo-mark">
						Р
					</span>
					<span>
						РАТНИК
						<small>
							МАГАЗИН ИГРУШЕК
						</small>
					</span>
				</a>
				<nav>
					<a href="{{ route('home') }}">
						Главная
					</a>
					<a href="{{ route('catalog.index') }}">
						Каталог
					</a>
					<a href="{{ route('catalog.index') }}#categories">
						Категории
					</a>
				</nav>
				<div class="head-actions">
					<a href="{{ route('cart.index') }}">
						Корзина
						<b>
							{{ array_sum(session('cart', [])) }}
						</b>
					</a>
					@auth
						<a href="{{ route('profile.index') }}">
							Профиль
						</a>
						@if (auth()->user()->is_admin)
							<a href="{{ route('admin.dashboard') }}">
								Админка
							</a>
						@endif
						<form method="POST" action="{{ route('logout') }}">
							@csrf
							<button class="link-button" type="submit">
								Выйти
							</button>
						</form>
					@else
						<a href="{{ route('login') }}">
							Войти
						</a>
					@endauth
				</div>
			</header>
			<main class="container site-main">
				@if (session('success'))
					<div class="alert success">
						{{ session('success') }}
					</div>
				@endif
				@if ($errors->any())
					<div class="alert error">
						<b>
							Проверьте данные:
						</b>
						<ul>
							@foreach ($errors->all() as $error)
								<li>
									{{ $error }}
								</li>
							@endforeach
						</ul>
					</div>
				@endif
				@yield('content')
			</main>
			<footer>
				<div class="container footer-grid">
					<div>
						<div class="logo footer-logo">
							РАТНИК
						</div>
						<p>
							Игрушки для больших приключений.
						</p>
					</div>
					<div>
						<b>
							Покупателям
						</b>
						<a href="{{ route('catalog.index') }}">
							Каталог
						</a>
						<a href="{{ route('cart.index') }}">
							Корзина
						</a>
					</div>
					<div>
						<b>
							Информация
						</b>
						<span>
							Оплата — демонстрационный режим
						</span>
						<span>
							Доставка и самовывоз
						</span>
					</div>
				</div>
				<div class="copyright">
					©
					{{ date('Y') }}
					Ратник. Учебный проект.
				</div>
			</footer>
		</div>
	</body>
</html>
