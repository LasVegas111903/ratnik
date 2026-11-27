<?php $__env->startSection('title','Оформление заказа — Ратник'); ?>
<?php $__env->startSection('content'); ?>
	<div class="page-heading">
		<span class="eyebrow">
			RATNIK / CHECKOUT
		</span>
		<h1>
			Оформление заказа
		</h1>
	</div>
	<form method="post" action="<?php echo e(route('checkout.store')); ?>" class="checkout-form">
		<?php echo csrf_field(); ?>
		<div class="form-panel">
			<h2>
				Контактные данные
			</h2>
			<label>
				Имя и фамилия
				<input name="customer_name" value="<?php echo e(old('customer_name',auth()->user()->name??'')); ?>" required>
			</label>
			<div class="form-row">
				<label>
					Email
					<input type="email" name="customer_email" value="<?php echo e(old('customer_email',auth()->user()->email??'')); ?>" required>
				</label>
				<label>
					Телефон
					<input name="customer_phone" value="<?php echo e(old('customer_phone',auth()->user()->phone??'')); ?>" required>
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
				<?php echo e($settings->pickup_address); ?>

				<?php if($settings->pickup_instructions): ?>
					<br>
					<?php echo e($settings->pickup_instructions); ?>

				<?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/checkout/index.blade.php ENDPATH**/ ?>