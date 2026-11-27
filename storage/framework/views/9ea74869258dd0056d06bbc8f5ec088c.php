<?php $__env->startSection('title','Регистрация — Ратник'); ?>
<?php $__env->startSection('content'); ?>
	<div class="auth-wrap">
		<form method="post" action="<?php echo e(route('register.store')); ?>" class="form-panel auth-card">
			<?php echo csrf_field(); ?>
			<span class="eyebrow">
				RATNIK / NEW ACCOUNT
			</span>
			<h1>
				Регистрация
			</h1>
			<label>
				Имя
				<input name="name" value="<?php echo e(old('name')); ?>" required>
			</label>
			<label>
				Email
				<input type="email" name="email" value="<?php echo e(old('email')); ?>" required>
			</label>
			<label>
				Телефон
				<input name="phone" value="<?php echo e(old('phone')); ?>">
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
				<a href="<?php echo e(route('login')); ?>">
					Войти
				</a>
			</p>
		</form>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/auth/register.blade.php ENDPATH**/ ?>