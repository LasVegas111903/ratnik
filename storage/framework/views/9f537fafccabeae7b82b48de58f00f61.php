<?php $__env->startSection('title', 'Оплата заказа — Ратник'); ?>
<?php $__env->startSection('content'); ?>
	<div class="page-heading">
		<span class="eyebrow">
			RATNIK / PAYMENT SIMULATION
		</span>
		<h1>
			Заказ №
			<?php echo e($order->id); ?>

		</h1>
		<p>
			Подтверждение демонстрационной оплаты.
		</p>
	</div>
	<div class="payment-panel">
		<div class="summary-line">
			<span>
				Сумма заказа
			</span>
			<strong>
				<?php echo e(number_format($order->total_price, 0, ',', ' ')); ?>

				₽
			</strong>
		</div>
		<div class="summary-line">
			<span>
				Статус оплаты
			</span>
			<b>
				<?php echo e($order->payment_status_label); ?>

			</b>
		</div>
		<ul>
			<?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<li>
					<?php echo e($item->product_name); ?>

					×
					<?php echo e($item->quantity); ?>

					—
					<?php echo e(number_format($item->price * $item->quantity, 0, ',', ' ')); ?>

					₽
				</li>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		</ul>
		<?php if($order->delivery_method === 'pickup'): ?>
			<div class="pickup-note">
				<b>
					Самовывоз:
				</b>
				<?php echo e($order->pickup_address); ?>

				<?php if($order->pickup_instructions): ?>
					<p>
						<?php echo e($order->pickup_instructions); ?>

					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if($order->payment_status !== 'paid' && $order->order_status !== 'cancelled'): ?>
			<form method="POST" action="<?php echo e(route('orders.pay', $order)); ?>">
				<?php echo csrf_field(); ?>
				<button class="btn full" type="submit">
					Подтвердить имитацию оплаты
				</button>
			</form>
		<?php else: ?>
			<p>
				Этот заказ уже обработан.
			</p>
		<?php endif; ?>
	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/checkout/payment.blade.php ENDPATH**/ ?>