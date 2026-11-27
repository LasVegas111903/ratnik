<?php $__env->startSection('title','Корзина — Ратник'); ?>
<?php $__env->startSection('content'); ?>
	<div class="page-heading">
		<span class="eyebrow">
			RATNIK / ORDER
		</span>
		<h1>
			Корзина
		</h1>
	</div>
	<?php if($items->isEmpty()): ?>
		<div class="empty-state">
			<h2>
				Корзина пока пуста
			</h2>
			<p>
				Добавь товары из каталога.
			</p>
			<a class="btn" href="<?php echo e(route('catalog.index')); ?>">
				В каталог
			</a>
		</div>
	<?php else: ?>
		<div class="cart-layout">
			<div class="cart-list">
				<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
					<article class="cart-row">
						<div class="cart-thumb">
							Р
						</div>
						<div class="cart-product">
							<b>
								<?php echo e($row['product']->name); ?>

							</b>
							<small>
								<?php echo e(number_format($row['product']->price,0,',',' ')); ?>

								₽ / шт.
							</small>
						</div>
						<form method="post" action="<?php echo e(route('cart.update',$row['product'])); ?>" class="quantity-form">
							<?php echo csrf_field(); ?>
							<?php echo method_field('PATCH'); ?>
							<input type="number" name="quantity" min="1" max="<?php echo e($row['product']->quantity); ?>" value="<?php echo e($row['quantity']); ?>">
							<button class="text-link">
								Обновить
							</button>
						</form>
						<b>
							<?php echo e(number_format($row['subtotal'],0,',',' ')); ?>

							₽
						</b>
						<form method="post" action="<?php echo e(route('cart.remove',$row['product'])); ?>">
							<?php echo csrf_field(); ?>
							<?php echo method_field('DELETE'); ?>
							<button class="remove">
								×
							</button>
						</form>
					</article>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			</div>
			<aside class="summary">
				<span>
					ИТОГО
				</span>
				<strong>
					<?php echo e(number_format($total,0,',',' ')); ?>

					₽
				</strong>
				<p>
					Стоимость доставки уточняется при оформлении.
				</p>
				<a class="btn full" href="<?php echo e(route('checkout.index')); ?>">
					Оформить заказ
				</a>
			</aside>
		</div>
	<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/cart/index.blade.php ENDPATH**/ ?>