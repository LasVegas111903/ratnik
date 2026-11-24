@extends('layouts.admin')
@section('content')
	<span class="eyebrow">
		CATALOG / EDITOR
	</span>
	<h1>
		{{ $product->exists?'Изменить товар':'Новый товар' }}
	</h1>
	<form class="admin-panel form-panel" method="post" enctype="multipart/form-data" action="{{ $product->exists?route('admin.products.update',$product):route('admin.products.store') }}">
		@csrf
		@if($product->exists)
			@method('PUT')
		@endif
		<label>
			Название
			<input name="name" value="{{ old('name',$product->name) }}" required>
		</label>
		<label>
			Категория
			<select name="category_id" required>
				@foreach($categories as $category)
					<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
						{{ $category->name }}
					</option>
				@endforeach
			</select>
		</label>
		<div class="form-row">
			<label>
				Цена, ₽
				<input type="number" name="price" min="0" step="0.01" value="{{ old('price',$product->price) }}" required>
			</label>
			<label>
				Количество
				<input type="number" name="quantity" min="0" value="{{ old('quantity',$product->quantity??0) }}" required>
			</label>
		</div>
		<label>
			Описание
			<textarea name="description" rows="5">{{ old('description',$product->description) }}</textarea>
		</label>
		<label>
			Изображение
			<input type="file" name="image" accept="image/*">
		</label>
		@if($product->image)
			<div class="current-image">
				<img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
				<small>
					Текущее изображение
				</small>
			</div>
		@endif
		<label class="radio-line">
			<input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> Показывать в каталоге
		</label>
		<button class="btn">
			Сохранить
		</button>
		<a class="text-link" href="{{ route('admin.products.index') }}">
			Назад
		</a>
	</form>
@endsection
