<?php $__env->startSection('title','Вход — Ратник'); ?>
<?php $__env->startSection('content'); ?>
	<div class="auth-wrap">
		<form method="post" action="<?php echo e(route('login.store')); ?>" class="form-panel auth-card">
			<?php echo csrf_field(); ?>
			<span class="eyebrow">
				RATNIK / ACCESS
			</span>
			<h1>
				Вход
			</h1>
			<label>
				Email
				<input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus>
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
				<a href="<?php echo e(route('register')); ?>">
					Зарегистрироваться
				</a>
			</p>
		</form>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/auth/login.blade.php ENDPATH**/ ?>