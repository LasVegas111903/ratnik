<?php $__env->startSection('title','Ратник — игрушки для приключений'); ?>
<?php $__env->startSection('content'); ?>
	<section class="hero">
		<div class="hero-copy">
			<span class="eyebrow">
				КАТАЛОГ ИГРУШЕК
			</span>
			<h1>
				ВРЕМЯ
				<br>
				<i>
					ДЕЙСТВОВАТЬ.
				</i>
			</h1>
			<p>
				Игрушки для сюжетных игр, коллекционирования и больших приключений. Выбирай снаряжение для своей истории.
			</p>
			<a class="btn" href="<?php echo e(route('catalog.index')); ?>">
				Перейти в каталог
				<span>
					↗
				</span>
			</a>
		</div>
		<div class="hero-art">
			<div class="crosshair">
				R
			</div>
			<div class="hero-caption">
				RATNIK / FIELD SUPPLY
				<br>
				<small>
					ИГРОВАЯ ЭКИПИРОВКА
				</small>
			</div>
		</div>
		<div class="hero-index">
			01 — 09 / КАТЕГОРИИ
		</div>
	</section>
	<section id="categories" class="section">
		<div class="section-head">
			<div>
				<span class="eyebrow">
					ВЫБИРАЙ СВОЁ
				</span>
				<h2>
					Категории
				</h2>
			</div>
			<a class="text-link" href="<?php echo e(route('catalog.index')); ?>">
				Весь каталог ↗
			</a>
		</div>
		<div class="category-grid">
			<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<a class="category-tile" href="<?php echo e(route('catalog.index',['category'=>$category->code])); ?>">
					<span class="category-code">
						<?php echo e(str_pad($loop->iteration,2,'0',STR_PAD_LEFT)); ?>

					</span>
					<b>
						<?php echo e($category->name); ?>

					</b>
					<small>
						<?php echo e($category->products_count); ?>

						товаров
					</small>
					<span class="tile-arrow">
						↗
					</span>
				</a>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
		</div>
	</section>
	<section class="section">
		<div class="section-head">
			<div>
				<span class="eyebrow">
					ПОСЛЕДНИЕ ПОСТУПЛЕНИЯ
				</span>
				<h2>
					Новинки
				</h2>
			</div>
			<a class="text-link" href="<?php echo e(route('catalog.index',['sort'=>'new'])); ?>">
				Смотреть всё ↗
			</a>
		</div>
		<div class="product-grid">
			<?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
				<?php echo $__env->make('partials.product-card', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
			<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
				<p>
					Каталог скоро пополнится.
				</p>
			<?php endif; ?>
		</div>
	</section>
	<section class="promo">
		<span class="eyebrow">
			ПОДХОД РАТНИКА
		</span>
		<h2>
			Не просто игрушки.
			<br>
			<i>
				Повод придумать историю.
			</i>
		</h2>
		<p>
			Подбирай наборы, собирай коллекции и создавай собственные игровые сценарии.
		</p>
		<a class="btn btn-outline" href="<?php echo e(route('catalog.index')); ?>">
			Выбрать игрушку
		</a>
	</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\domains\ratnik-main\resources\views/home.blade.php ENDPATH**/ ?>