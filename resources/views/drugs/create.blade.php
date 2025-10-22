<!DOCTYPE html>
<html>
<head>
    <title>Добавить лекарство</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Добавить новое лекарство</h1>
        @include('drugs._form', ['action' => route('drugs.store')])
    </div>
</body>
</html>