<article class="product-card">
	<a class="product-picture" href="{{ route('products.show',$product) }}">
		@if($product->image)
			<img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
		@else
			<span class="picture-placeholder">
				Р
			</span>
		@endif
		@if($product->quantity<1)
			<em>
				Нет в наличии
			</em>
		@endif
	</a>
	<div class="product-info">
		<small>
			{{ $product->category->name ?? 'Игрушки' }}
		</small>
		<h3>
			<a href="{{ route('products.show',$product) }}">
				{{ $product->name }}
			</a>
		</h3>
		<div class="product-bottom">
			<strong>
				{{ number_format($product->price,0,',',' ') }}
				₽
			</strong>
			<form method="post" action="{{ route('cart.add',$product) }}">
				@csrf
				<input type="hidden" name="quantity" value="1">
				<button class="btn small" @disabled($product->quantity < 1)>В корзину
				</button>
			</form>
		</div>
		<small class="stock">
			{{ $product->quantity>0?'В наличии: '.$product->quantity:'Ожидается поступление' }}
		</small>
	</div>
</article>
