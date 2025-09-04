<!DOCTYPE html>
<html>
<head>
    <title>Lista Progetti</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h1>Lista Progetti</h1>
    <a href="{{ route('admin.projects.create') }}">Crea nuovo progetto</a>
    <br><br>
        @foreach($projects as $project)
                <div>
                        <strong>{{ $project->title }}</strong>
                        <br>
                        {{ $project->description }}
                        <br>
                        <a href="{{ route('admin.projects.show', $project) }}">Visualizza Dettagli</a>
                        <a href="{{ route('admin.projects.edit', $project) }}">Modifica</a>
                        <!-- Bottone per aprire la modale di conferma -->
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $project->id }}">
                                Elimina
                        </button>

                        <!-- Modale Bootstrap -->
                        <div class="modal fade" id="deleteModal{{ $project->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $project->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel{{ $project->id }}">Conferma eliminazione</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Sei sicuro di voler eliminare il progetto "{{ $project->title }}"?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Elimina</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                <br>
        @endforeach
    <!-- Bootstrap JS (necessario per le modali) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
