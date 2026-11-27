<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>
			<?php echo $__env->yieldContent('title', 'Ратник — магазин игрушек'); ?>
		</title>
		<link rel="stylesheet" href="<?php echo e(asset('css/ratnik.css')); ?>">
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
				<a class="logo" href="<?php echo e(route('home')); ?>">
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
					<a href="<?php echo e(route('home')); ?>">
						Главная
					</a>
					<a href="<?php echo e(route('catalog.index')); ?>">
						Каталог
					</a>
					<a href="<?php echo e(route('catalog.index')); ?>#categories">
						Категории
					</a>
				</nav>
				<div class="head-actions">
					<a href="<?php echo e(route('cart.index')); ?>">
						Корзина
						<b>
							<?php echo e(array_sum(session('cart', []))); ?>

						</b>
					</a>
					<?php if(auth()->guard()->check()): ?>
						<a href="<?php echo e(route('profile.index')); ?>">
							Профиль
						</a>
						<?php if(auth()->user()->is_admin): ?>
							<a href="<?php echo e(route('admin.dashboard')); ?>">
								Админка
							</a>
						<?php endif; ?>
						<form method="POST" action="<?php echo e(route('logout')); ?>">
							<?php echo csrf_field(); ?>
							<button class="link-button" type="submit">
								Выйти
							</button>
						</form>
					<?php else: ?>
						<a href="<?php echo e(route('login')); ?>">
							Войти
						</a>
					<?php endif; ?>
				</div>
			</header>
			<main class="container site-main">
				<?php if(session('success')): ?>
					<div class="alert success">
						<?php echo e(session('success')); ?>

					</div>
				<?php endif; ?>
				<?php if($errors->any()): ?>
					<div class="alert error">
						<b>
							Проверьте данные:
						</b>
						<ul>
							<?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
								<li>
									<?php echo e($error); ?>

								</li>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</ul>
					</div>
				<?php endif; ?>
				<?php echo $__env->yieldContent('content'); ?>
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
						<a href="<?php echo e(route('catalog.index')); ?>">
							Каталог
						</a>
						<a href="<?php echo e(route('cart.index')); ?>">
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
					<?php echo e(date('Y')); ?>

					Ратник. Учебный проект.
				</div>
			</footer>
		</div>
	</body>
</html>
<?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>