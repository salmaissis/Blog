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
                    <div class="card-header bg-primary text-white">
                        <h2 class="mb-0">Créer un nouvel article</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="/articles">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="titre" 
                                       name="titre" 
                                       placeholder="Entrez le titre de l'article" 
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="contenu" class="form-label">Contenu</label>
                                <textarea class="form-control" 
                                          id="contenu" 
                                          name="contenu" 
                                          rows="8" 
                                          placeholder="Écrivez le contenu de l'article..." 
                                          required></textarea>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/articles" class="btn btn-secondary">
                                    Retour
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>