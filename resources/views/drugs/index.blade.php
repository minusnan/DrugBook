<!DOCTYPE html>
<html>
<head>
    <title>База лекарств</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- JavaScript для динамического поиска -->
	<script>
	document.addEventListener('DOMContentLoaded', function() {
		const searchInput = document.getElementById('searchInput');
		const searchForm = document.getElementById('searchForm');
		let searchTimeout;
		
		// Динамический поиск при вводе
		searchInput.addEventListener('input', function() {
			clearTimeout(searchTimeout);
			
			// Ждём 500ms после окончания ввода
			searchTimeout = setTimeout(function() {
				if (searchInput.value.trim() !== '') {
					searchForm.submit();
				}
			}, 500);
		});
		
		// Авто-поиск при очистке поля (если был поиск)
		searchInput.addEventListener('keydown', function(e) {
			if (e.key === 'Backspace' || e.key === 'Delete') {
				clearTimeout(searchTimeout);
				searchTimeout = setTimeout(function() {
					if (searchInput.value === '') {
						searchForm.submit();
					}
				}, 300);
			}
		});
	});
	</script>
</head>
<body>
    <div class="container mt-4">
        <h1>База лекарств</h1>
        
        <div class="row mb-4">
			<div class="col-md-6">
				<form id="searchForm" action="{{ route('drugs.index') }}" method="GET">
					<div class="input-group">
						<input type="text" 
							   id="searchInput"
							   name="search" 
							   class="form-control" 
							   placeholder="Начните вводить название..." 
							   value="{{ $search ?? '' }}"
							   autocomplete="off"
							   autofocus>
						<button class="btn btn-outline-secondary" type="submit" style="display: none;">
							Поиск
						</button>
						@if(isset($search))
							<a href="{{ route('drugs.index') }}" class="btn btn-outline-danger">Очистить</a>
						@endif
					</div>
				</form>
			</div>
			<div class="col-md-6 text-end">
				<a href="{{ route('drugs.create') }}" class="btn btn-primary">Добавить лекарство</a>
			</div>
		</div>

        @if(isset($search))
            <div class="alert alert-info">
                Результаты поиска по: "<strong>{{ $search }}</strong>"
                <a href="{{ route('drugs.index') }}" class="float-end">Показать все</a>
            </div>
        @endif
        
        @if($drugs->count() > 0)
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($drugs as $drug)
                    <tr>
                        <td>{{ $drug->id }}</td>
                        <td>{{ $drug->name }}</td>
                        <td>{{ $drug->description ?? '—' }}</td>
                        <td>{{ $drug->price ? number_format($drug->price, 2) . ' руб.' : '—' }}</td>
                        <td>
							<a href="{{ route('drugs.edit', $drug->id) }}" class="btn btn-sm btn-warning">Редактировать</a>
							
							<form action="{{ route('drugs.destroy', $drug->id) }}" method="POST" style="display: inline;">
								@csrf
								@method('DELETE')
								<button type="submit" class="btn btn-sm btn-danger" 
										onclick="return confirm('Удалить это лекарство?')">Удалить</button>
							</form>
						</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-warning text-center">
                @if(isset($search))
                    По запросу "{{ $search }}" ничего не найдено.
                @else
                    Лекарств пока нет. <a href="{{ route('drugs.create') }}">Добавить первое лекарство</a>
                @endif
            </div>
        @endif
    </div>
</body>
</html>