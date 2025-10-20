<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::published()
            ->with('author')
            ->latest('published_at');

        // Recherche
        if ($search = $request->input('search')) {
            $query->search($search);
        }

        // Filtrer par catégorie
        if ($category = $request->input('category')) {
            $query->byCategory($category);
        }

        $articles = $query->paginate(12);

        // Récupérer les catégories disponibles
        $categories = Article::published()
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('articles.index', compact('articles', 'categories'));
    }

    public function show(Article $article)
    {
        if (!$article->isPublished()) {
            abort(404);
        }

        $article->incrementViews();
        $article->load('author');

        // Articles similaires
        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}

