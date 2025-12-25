<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Article;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $request->validate(['contenu' => 'required']);

        Comment::create([
            'contenu' => $request->contenu,
            'article_id' => $article->id,
            'user_id' => auth()->id()
        ]);

        return back();
    }
}
