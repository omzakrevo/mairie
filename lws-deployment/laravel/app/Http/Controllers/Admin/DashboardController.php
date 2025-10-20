<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Offer;
use App\Models\BirthCertificateRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques globales
        $stats = [
            'total_requests' => BirthCertificateRequest::count(),
            'pending_requests' => BirthCertificateRequest::pending()->count(),
            'processing_requests' => BirthCertificateRequest::processing()->count(),
            'ready_requests' => BirthCertificateRequest::ready()->count(),
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_offers' => Offer::count(),
            'active_offers' => Offer::active()->count(),
            'total_users' => User::count(),
        ];

        // Demandes récentes
        $recentRequests = BirthCertificateRequest::with('processor')
            ->latest()
            ->take(5)
            ->get();

        // Temps moyen de traitement
        $avgProcessingTime = BirthCertificateRequest::whereNotNull('processed_at')
            ->get()
            ->avg(function ($request) {
                return $request->getProcessingDays();
            });

        // Statistiques par statut (pour le graphique)
        $requestsByStatus = BirthCertificateRequest::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // Demandes par mois (derniers 6 mois)
        $requestsByMonth = BirthCertificateRequest::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentRequests',
            'avgProcessingTime',
            'requestsByStatus',
            'requestsByMonth'
        ));
    }
}

