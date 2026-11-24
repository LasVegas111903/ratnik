@extends('layouts.app')
@section('title','Ратник — игрушки для приключений')
@section('content')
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
			<a class="btn" href="{{ route('catalog.index') }}">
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
			<a class="text-link" href="{{ route('catalog.index') }}">
				Весь каталог ↗
			</a>
		</div>
		<div class="category-grid">
			@foreach($categories as $category)
				<a class="category-tile" href="{{ route('catalog.index',['category'=>$category->code]) }}">
					<span class="category-code">
						{{ str_pad($loop->iteration,2,'0',STR_PAD_LEFT) }}
					</span>
					<b>
						{{ $category->name }}
					</b>
					<small>
						{{ $category->products_count }}
						товаров
					</small>
					<span class="tile-arrow">
						↗
					</span>
				</a>
			@endforeach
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
			<a class="text-link" href="{{ route('catalog.index',['sort'=>'new']) }}">
				Смотреть всё ↗
			</a>
		</div>
		<div class="product-grid">
			@forelse($products as $product)
				@include('partials.product-card')
			@empty
				<p>
					Каталог скоро пополнится.
				</p>
			@endforelse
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
		<a class="btn btn-outline" href="{{ route('catalog.index') }}">
			Выбрать игрушку
		</a>
	</section>
@endsection
