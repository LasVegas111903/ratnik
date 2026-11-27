<article class="product-card">
	<a class="product-picture" href="<?php echo e(route('products.show',$product)); ?>">
		<?php if($product->image): ?>
			<img src="<?php echo e(asset('storage/'.$product->image)); ?>" alt="<?php echo e($product->name); ?>">
		<?php else: ?>
			<span class="picture-placeholder">
				Р
			</span>
		<?php endif; ?>
		<?php if($product->quantity<1): ?>
			<em>
				Нет в наличии
			</em>
		<?php endif; ?>
	</a>
	<div class="product-info">
		<small>
			<?php echo e($product->category->name ?? 'Игрушки'); ?>

		</small>
		<h3>
			<a href="<?php echo e(route('products.show',$product)); ?>">
				<?php echo e($product->name); ?>

			</a>
		</h3>
		<div class="product-bottom">
			<strong>
				<?php echo e(number_format($product->price,0,',',' ')); ?>

				₽
			</strong>
			<form method="post" action="<?php echo e(route('cart.add',$product)); ?>">
				<?php echo csrf_field(); ?>
				<input type="hidden" name="quantity" value="1">
				<button class="btn small" <?php if($product->quantity < 1): echo 'disabled'; endif; ?>>В корзину
				</button>
			</form>
		</div>
		<small class="stock">
			<?php echo e($product->quantity>0?'В наличии: '.$product->quantity:'Ожидается поступление'); ?>

		</small>
	</div>
</article>
<?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/partials/product-card.blade.php ENDPATH**/ ?>