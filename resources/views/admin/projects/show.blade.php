<!DOCTYPE html>
<html>
<head>
    <title>{{ $project->title }}</title>
</head>
<body>
    <h1>{{ $project->title }}</h1>
    <div>
        <strong>Descrizione:</strong>
        <br>
        {{ $project->description }}
    </div>
    <br>
    <a href="{{ route('admin.projects.index') }}">Torna alla Lista</a>
    |
    <a href="{{ route('admin.projects.edit', $project->id) }}">Modifica</a>
</body>
</html>
