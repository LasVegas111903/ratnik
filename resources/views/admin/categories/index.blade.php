@extends('layouts.admin')
@section('content')
	<span class="eyebrow">
		CATALOG / GROUPS
	</span>
	<h1>
		Категории
	</h1>
	<div class="admin-two-col">
		<form method="post" action="{{ route('admin.categories.store') }}" class="admin-panel form-panel">
			@csrf
			<h2>
				Новая категория
			</h2>
			<label>
				Код (латиницей)
				<input name="code" required placeholder="new-category">
			</label>
			<label>
				Название
				<input name="name" required>
			</label>
			<label>
				Описание
				<textarea name="description"></textarea>
			</label>
			<button class="btn">
				Добавить
			</button>
		</form>
		<div class="admin-panel">
			<table>
				<tr>
					<th>
						Название / код
					</th>
					<th>
						Товаров
					</th>
					<th>
						Действия
					</th>
				</tr>
				@foreach($categories as $c)
					<tr>
						<td>
							<form method="post" action="{{ route('admin.categories.update',$c) }}" class="category-edit">
								@csrf
								@method('PUT')
								<input name="name" value="{{ $c->name }}" required>
								<input name="code" value="{{ $c->code }}" required>
								<input name="description" value="{{ $c->description }}" placeholder="Описание">
								<button class="text-link">
									Сохранить
								</button>
							</form>
						</td>
						<td>
							{{ $c->products_count }}
						</td>
						<td>
							<form method="post" action="{{ route('admin.categories.destroy',$c) }}">
								@csrf
								@method('DELETE')
								<button class="danger-link">
									Удалить
								</button>
							</form>
						</td>
					</tr>
				@endforeach
			</table>
			{{ $categories->links() }}
		</div>
	</div>
@endsection
