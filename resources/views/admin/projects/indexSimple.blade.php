<!DOCTYPE html>
<html>
<head>
    <title>Admin - Progetti</title>
</head>
<body>
    <h1>Lista Progetti</h1>
    
    <a href="{{ route('admin.projects.create') }}">Nuovo Progetto</a>
    
    <table border="1">
        <tr>
            <th>Titolo</th>
            <th>Descrizione</th>
            <th>Azioni</th>
        </tr>
        @foreach($projects as $project)
        <tr>
            <td>{{ $project->title }}</td>
            <td>{{ $project->description }}</td>
            <td>
                <a href="{{ route('admin.projects.show', $project) }}">Visualizza</a>
                <a href="{{ route('admin.projects.edit', $project) }}">Modifica</a>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Elimina</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
