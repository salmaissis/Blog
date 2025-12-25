<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Articles') }}
        </h2>
    </x-slot>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="display-4">Liste des articles</h1>
            <a href="/articles/create" class="btn btn-primary btn-lg">
                <i class="bi bi-plus-circle"></i> Créer un nouvel article
            </a>
        </div>

        @if($articles->isEmpty())
            <div class="alert alert-info" role="alert">
                <h4 class="alert-heading">Aucun article</h4>
                <p>Il n'y a pas encore d'articles. Créez-en un pour commencer !</p>
            </div>
        @else
            <div class="row">
                @foreach($articles as $article)
                    <div class="col-md-12 mb-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">{{ $article->titre }}</h5>
                                <p class="card-text">{{ Str::limit($article->contenu, 150) }}</p>
                                <p class="text-muted small">
                                    <i class="bi bi-calendar"></i> {{ $article->created_at->format('d/m/Y') }}
                                </p>
                                <small>Par {{ $article->user ? $article->user->name : 'Anonyme' }} • {{ $article->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="card-footer bg-transparent border-top-0">
                                <a href="/articles/{{ $article->id }}" class="btn btn-outline-success btn-sm">
                                    Voir
                                </a>
                                <a href="/articles/{{ $article->id }}/edit" class="btn btn-outline-primary btn-sm">
                                    Modifier
                                </a>
                                <a href="/articles/{{ $article->id }}/remove" class="btn btn-outline-danger btn-sm">
                                    Supprimer
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</x-app-layout>
