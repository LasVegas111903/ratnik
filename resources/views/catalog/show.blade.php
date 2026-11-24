@extends('layouts.app')
@section('title',$product->name.' — Ратник')
@section('content')
	<div class="breadcrumbs">
		<a href="{{ route('catalog.index') }}">
			Каталог
		</a>
		/
		{{ $product->name }}
	</div>
	<section class="detail">
		<div class="detail-image">
			@if($product->image)
				<img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
			@else
				<span class="picture-placeholder">
					Р
				</span>
			@endif
		</div>
		<div class="detail-info">
			<span class="eyebrow">
				{{ $product->category->name }}
			</span>
			<h1>
				{{ $product->name }}
			</h1>
			<div class="detail-price">
				{{ number_format($product->price,0,',',' ') }}
				₽
			</div>
			<p>
				{{ $product->description ?: 'Описание товара пока не добавлено.' }}
			</p>
			<p class="stock">
				{{ $product->quantity>0?'В наличии: '.$product->quantity:'Нет в наличии' }}
			</p>
			<form method="post" action="{{ route('cart.add',$product) }}" class="add-form">
				@csrf
				<input type="number" name="quantity" value="1" min="1" max="{{ max(1,$product->quantity) }}">
				<button class="btn" @disabled($product->quantity < 1)>Добавить в корзину
				</button>
			</form>
		</div>
	</section>
	<section class="section reviews">
		<div class="section-head">
			<div>
				<span class="eyebrow">
					МНЕНИЯ ПОКУПАТЕЛЕЙ
				</span>
				<h2>
					Отзывы
				</h2>
			</div>
		</div>
		<div class="review-form">
			<h3>
				Оставить отзыв
			</h3>
			<form method="post" action="{{ route('reviews.store',$product) }}">
				@csrf
				<div class="form-row">
					<label>
						Ваше имя
						<input name="author_name" value="{{ auth()->user()->name ?? old('author_name') }}" required>
					</label>
					<label>
						Оценка
						<select name="rating" required>
							<option value="5">
								5 — отлично
							</option>
							<option value="4">
								4 — хорошо
							</option>
							<option value="3">
								3 — нормально
							</option>
							<option value="2">
								2 — плохо
							</option>
							<option value="1">
								1 — ужасно
							</option>
						</select>
					</label>
				</div>
				<label>
					Комментарий
					<textarea name="comment" rows="4" required>{{ old('comment') }}</textarea>
				</label>
				<button class="btn">
					Опубликовать отзыв
				</button>
			</form>
		</div>
		<div class="review-list">
			@forelse($reviews as $review)
				<article class="review">
					<div>
						<b>
							{{ $review->author_name }}
						</b>
						<span class="rating">
							{{ str_repeat('★',$review->rating) }}
							{{ str_repeat('☆',5-$review->rating) }}
						</span>
					</div>
					<p>
						{{ $review->comment }}
					</p>
					<small>
						{{ $review->created_at->format('d.m.Y') }}
					</small>
				</article>
			@empty
				<p>
					Пока нет отзывов. Будьте первым!
				</p>
			@endforelse
		</div>
		{{ $reviews->links() }}
	</section>
@endsection
