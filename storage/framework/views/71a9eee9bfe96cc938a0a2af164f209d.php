<?php $__env->startSection('title','Заказ оплачен — Ратник'); ?>
<?php $__env->startSection('content'); ?>
	<div class="success-page">
		<div class="success-icon">
			✓
		</div>
		<span class="eyebrow">
			RATNIK / CONFIRMED
		</span>
		<h1>
			Заказ принят
		</h1>
		<p>
			Заказ №
			<?php echo e($order->id); ?>

			успешно оплачен в демонстрационном режиме.
		</p>
		<p>
			Сумма:
			<b>
				<?php echo e(number_format($order->total_price,0,',',' ')); ?>

				₽
			</b>
		</p>
		<a class="btn" href="<?php echo e(route('catalog.index')); ?>">
			Вернуться в каталог
		</a>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/checkout/success.blade.php ENDPATH**/ ?>