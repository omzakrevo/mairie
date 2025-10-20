<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $query = Offer::active()
            ->with('creator')
            ->latest('published_at');

        // Filtrer par type
        if ($type = $request->input('type')) {
            $query->byType($type);
        }

        $offers = $query->paginate(12);

        return view('offers.index', compact('offers'));
    }

    public function show(Offer $offer)
    {
        if (!$offer->isPublished()) {
            abort(404);
        }

        $offer->incrementViews();
        $offer->load('creator');

        return view('offers.show', compact('offer'));
    }
}

