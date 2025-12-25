<x-app-layout>
    <div class="container mt-5">
        
        <h2>{{ $article->titre }}</h2>
        <p>{{ $article->contenu }}</p>
        @can('update', $article)
        @csrf
        @endcan
        <p style="font-size: 20px; margin-top:5pg; margin-bottom:5px; font-weight: 700">Commentaires</p>
        
        @foreach($article->comments as $comment)
        <p><b>{{ $comment->user->name }}</b> : {{ $comment->contenu }}</p>
        @endforeach
        <form method="POST" action="{{ route('comments.store',$article) }}">
        @csrf
        <textarea name="contenu" class="form-control mb-2" placeholder="Votre commentaire"></textarea>
        <button class="btn btn-primary">Commenter</button>
        </form>
    </div>
</x-app-layout>