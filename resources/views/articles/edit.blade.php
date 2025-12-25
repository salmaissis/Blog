<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Articles') }}
        </h2>
    </x-slot>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h2 class="mb-0"> Modifier l'article</h2>
                    </div>
                    <div class="card-body">
                        <form action="/articles/{{ $article->id }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="titre" 
                                       name="titre" 
                                       value="{{ $article->titre }}" 
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="contenu" class="form-label">Contenu</label>
                                <textarea class="form-control" 
                                          id="contenu" 
                                          name="contenu" 
                                          rows="8" 
                                          required>{{ $article->contenu }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/articles" class="btn btn-secondary">
                                    Retour
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>