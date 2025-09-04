<!DOCTYPE html>
<html>
<head>
    <title>Nuovo Progetto</title>
</head>
<body>
    <h1>Nuovo Progetto</h1>
    
    <form action="{{ route('admin.projects.store') }}" method="POST">
        @csrf
        
        <p>
            <label>Titolo:</label><br>
            <input type="text" name="title" required>
        </p>
        
        <p>
            <label>Descrizione:</label><br>
            <textarea name="description" required></textarea>
        </p>
        
        <p>
            <button type="submit">Salva</button>
            <a href="{{ route('admin.projects.index') }}">Annulla</a>
        </p>
    </form>
</body>
</html>
