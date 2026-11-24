@extends('layouts.app')
@section('title','Каталог — Ратник')
@section('content')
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
		<input name="q" value="{{ request('q') }}" placeholder="Название товара">
		<select name="category">
			<option value="">
				Все категории
			</option>
			@foreach($categories as $c)
				<option value="{{ $c->code }}" @selected(request('category') === $c->code)>
					{{ $c->name }}
				</option>
			@endforeach
		</select>
		<input type="number" name="min" min="0" step="1" value="{{ request('min') }}" placeholder="Цена от">
		<input type="number" name="max" min="0" step="1" value="{{ request('max') }}" placeholder="Цена до">
		<select name="sort">
			<option value="new">
				Сначала новые
			</option>
			<option value="price_asc" @selected(request('sort')==='price_asc')>
				Сначала дешевле
			</option>
			<option value="price_desc" @selected(request('sort')==='price_desc')>
				Сначала дороже
			</option>
			<option value="name" @selected(request('sort')==='name')>
				По названию
			</option>
		</select>
		<label class="check">
			<input type="checkbox" name="available" value="1" @checked(request()->boolean('available'))> В наличии
		</label>
		<button class="btn">
			Применить
		</button>
		<a class="reset" href="{{ route('catalog.index') }}">
			Сбросить
		</a>
	</form>
	<div class="catalog-meta">
		Найдено товаров:
		{{ $products->total() }}
	</div>
	<div class="product-grid">
		@forelse($products as $product)
			@include('partials.product-card')
		@empty
			<div class="empty-state">
				По вашему запросу ничего не найдено.
			</div>
		@endforelse
	</div>
	<div class="pagination">
		{{ $products->links() }}
	</div>
@endsection
