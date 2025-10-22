<!DOCTYPE html>
<html>
<head>
    <title>Редактировать лекарство</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Редактировать лекарство: {{ $drug->name }}</h1>
        @include('drugs._form', [
            'action' => route('drugs.update', $drug->id),
            'drug' => $drug
        ])
    </div>
</body>
</html>