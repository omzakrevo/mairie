<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Offer;

class HomeController extends Controller
{
    public function index()
    {
        $recentArticles = Article::published()
            ->latest('published_at')
            ->take(6)
            ->get();

        $activeOffers = Offer::active()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('home', compact('recentArticles', 'activeOffers'));
    }
}

