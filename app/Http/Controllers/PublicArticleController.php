<?php

namespace App\Http\Controllers;

use App\Models\Article;

class PublicArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('status', 'Terbit')
            ->latest()
            ->get();

        return view('articles.index', compact('articles'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)
            ->where('status', 'Terbit')
            ->firstOrFail();

        return view('articles.show', compact('article'));
    }
}
