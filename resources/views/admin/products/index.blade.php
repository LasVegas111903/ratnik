@extends('layouts.admin')
@section('content')
	<div class="admin-title-row">
		<div>
			<span class="eyebrow">
				CATALOG / INVENTORY
			</span>
			<h1>
				Товары
			</h1>
		</div>
		<a class="btn" href="{{ route('admin.products.create') }}">
			Добавить товар
		</a>
	</div>
	<div class="admin-panel">
		<table>
			<tr>
				<th>
					Товар
				</th>
				<th>
					Категория
				</th>
				<th>
					Цена
				</th>
				<th>
					Остаток
				</th>
				<th>
					Активен
				</th>
				<th>
					Действия
				</th>
			</tr>
			@foreach($products as $product)
				<tr>
					<td>
						{{ $product->name }}
					</td>
					<td>
						{{ $product->category->name }}
					</td>
					<td>
						{{ $product->price }}
						₽
					</td>
					<td>
						{{ $product->quantity }}
					</td>
					<td>
						{{ $product->is_active?'Да':'Нет' }}
					</td>
					<td class="table-actions">
						<a href="{{ route('admin.products.edit',$product) }}">
							Изменить
						</a>
						<form method="post" action="{{ route('admin.products.destroy',$product) }}" onsubmit="return confirm('Удалить или скрыть товар?')">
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
		{{ $products->links() }}
	</div>
@endsection
