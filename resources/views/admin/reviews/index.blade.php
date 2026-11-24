@extends('layouts.admin')
@section('content')
	<span class="eyebrow">
		CUSTOMER / FEEDBACK
	</span>
	<h1>
		Отзывы
	</h1>
	<div class="admin-panel">
		<table>
			<tr>
				<th>
					Товар
				</th>
				<th>
					Автор
				</th>
				<th>
					Оценка
				</th>
				<th>
					Комментарий
				</th>
				<th>
				</th>
			</tr>
			@foreach($reviews as $r)
				<tr>
					<td>
						{{ $r->product->name }}
					</td>
					<td>
						{{ $r->author_name }}
					</td>
					<td>
						{{ $r->rating }}
						/5
					</td>
					<td>
						{{ Str::limit($r->comment,120) }}
					</td>
					<td>
						<form method="post" action="{{ route('admin.reviews.destroy',$r) }}">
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
		{{ $reviews->links() }}
	</div>
@endsection
