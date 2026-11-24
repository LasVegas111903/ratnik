@extends('layouts.admin')
@section('content')
	<span class="eyebrow">
		STORE / CONFIGURATION
	</span>
	<h1>
		Настройки магазина
	</h1>
	<form method="post" action="{{ route('admin.settings.update') }}" class="admin-panel form-panel">
		@csrf
		@method('PUT')
		<h2>
			Самовывоз
		</h2>
		<label>
			Адрес пункта самовывоза
			<textarea name="pickup_address" rows="3" required>{{ old('pickup_address',$settings->pickup_address) }}</textarea>
		</label>
		<label>
			Инструкции
			<textarea name="pickup_instructions" rows="4">{{ old('pickup_instructions',$settings->pickup_instructions) }}</textarea>
		</label>
		<button class="btn">
			Сохранить настройки
		</button>
	</form>
@endsection
