<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Articles') }}
        </h2>
    </x-slot>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-danger">
                    <div class="card-header bg-danger text-white">
                        <h2 class="mb-0">Supprimer l'article</h2>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning" role="alert">
                            <h5 class="alert-heading">Attention !</h5>
                            <p>Êtes-vous sûr de vouloir supprimer l'article suivant ? Cette action est irréversible.</p>
                        </div>

                        <div class="card mb-4">
                            <div class="card-body bg-light">
                                <h5 class="card-title text-primary">{{ $article->titre }}</h5>
                                <p class="card-text">{{ Str::limit($article->contenu, 200) }}</p>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-calendar"></i> Créé le {{ $article->created_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                        </div>

                        <form action="{{ url('/articles/' . $article->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            
                            <div class="d-flex justify-content-between">
                                <a href="{{ url('/articles') }}" class="btn btn-secondary">
                                    Annuler
                                </a>
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous vraiment sûr ?')">
                                    Oui, supprimer définitivement
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout> 