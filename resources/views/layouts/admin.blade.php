<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>
			Администрирование — Ратник
		</title>
		<link rel="stylesheet" href="{{ asset('css/ratnik.css') }}">
	</head>
	<body class="admin-body">
		<header class="admin-top">
			<a class="logo" href="{{ route('admin.dashboard') }}">
				РАТНИК
				<small>
					/ ADMIN
				</small>
			</a>
			<a href="{{ route('home') }}">
				Открыть магазин ↗
			</a>
		</header>
		<div class="admin-shell">
			<aside class="admin-nav">
				<b>
					УПРАВЛЕНИЕ
				</b>
				<a href="{{ route('admin.dashboard') }}">
					Обзор
				</a>
				<a href="{{ route('admin.products.index') }}">
					Товары
				</a>
				<a href="{{ route('admin.categories.index') }}">
					Категории
				</a>
				<a href="{{ route('admin.orders.index') }}">
					Заказы
				</a>
				<a href="{{ route('admin.reviews.index') }}">
					Отзывы
				</a>
				<a href="{{ route('admin.settings.edit') }}">
					Настройки
				</a>
			</aside>
			<main class="admin-content">
				@if (session('success'))
					<div class="alert success">
						{{ session('success') }}
					</div>
				@endif
				@if ($errors->any())
					<div class="alert error">
						@foreach ($errors->all() as $error)
							<p>
								{{ $error }}
							</p>
						@endforeach
					</div>
				@endif
				@yield('content')
			</main>
		</div>
	</body>
</html>
