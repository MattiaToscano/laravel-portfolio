<form action="{{ route('admin.projects.update', $project) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="title" value="{{ $project->title }}" required>
    <br>
    <textarea name="description" required>{{ $project->description }}</textarea>
    <br>
    <button type="submit">Salva</button>
</form>