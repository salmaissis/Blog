<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('user')->latest()->get();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'titre' => 'required',
            'contenu' => 'required',
        ]);
        Article::create([
            'titre' => $request->titre,
            'contenu' => $request->contenu,
            'user_id' => auth()->user()->id,
        ]);
        return redirect('/articles');
    }
    public function show(Article $article)
    {
        $article->load('comments.user');
        return view('articles.show', compact('article'));
    }
    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);
        $article->update($request->only('titre','contenu'));
        return redirect()->route('articles.index', $article);
    }
    public function remove($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.delete', compact('article'));
    }

    public function delete(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        return redirect('/articles');
    }
}
