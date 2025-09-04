<form action="{{ route('admin.projects.store') }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Titolo" required>
    <br>
    <textarea name="description" placeholder="Descrizione" required></textarea>
    <br>
    <button type="submit">Crea</button>
</form>