<?php $__env->startSection('title','Каталог — Ратник'); ?>
<?php $__env->startSection('content'); ?>
	<div class="page-heading">
		<span class="eyebrow">
			RATNIK / CATALOG
		</span>
		<h1>
			Каталог
		</h1>
		<p>
			Найди игрушку для следующего приключения.
		</p>
	</div>
	<form class="filters" method="get">
		<input name="q" value="<?php echo e(request('q')); ?>" placeholder="Название товара">
		<select name="category">
			<option value="">
				Все категории
			</option>
			<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<option value="<?php echo e($c->code); ?>" <?php if(request('category') === $c->code): echo 'selected'; endif; ?>>
					<?php echo e($c->name); ?>

				</option>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		</select>
		<input type="number" name="min" min="0" step="1" value="<?php echo e(request('min')); ?>" placeholder="Цена от">
		<input type="number" name="max" min="0" step="1" value="<?php echo e(request('max')); ?>" placeholder="Цена до">
		<select name="sort">
			<option value="new">
				Сначала новые
			</option>
			<option value="price_asc" <?php if(request('sort')==='price_asc'): echo 'selected'; endif; ?>>
				Сначала дешевле
			</option>
			<option value="price_desc" <?php if(request('sort')==='price_desc'): echo 'selected'; endif; ?>>
				Сначала дороже
			</option>
			<option value="name" <?php if(request('sort')==='name'): echo 'selected'; endif; ?>>
				По названию
			</option>
		</select>
		<label class="check">
			<input type="checkbox" name="available" value="1" <?php if(request()->boolean('available')): echo 'checked'; endif; ?>> В наличии
		</label>
		<button class="btn">
			Применить
		</button>
		<a class="reset" href="<?php echo e(route('catalog.index')); ?>">
			Сбросить
		</a>
	</form>
	<div class="catalog-meta">
		Найдено товаров:
		<?php echo e($products->total()); ?>

	</div>
	<div class="product-grid">
		<?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
			<?php echo $__env->make('partials.product-card', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
		<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
			<div class="empty-state">
				По вашему запросу ничего не найдено.
			</div>
		<?php endif; ?>
	</div>
	<div class="pagination">
		<?php echo e($products->links()); ?>

	</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/catalog/index.blade.php ENDPATH**/ ?>