<?php

namespace App\Http\Controllers;

use App\Services\SystemPerformanceService;
use Illuminate\Http\Request;

class PerformanceAnalyticsController extends Controller
{
    /**
     * Menampilkan Dasbor Visual Metrik Performa Sistem SKMS
     * (Tren Pencarian, Rasio Duplikasi TF-IDF, Status FAQ, Kategori & Kualitas).
     */
    public function index(Request $request, SystemPerformanceService $performanceService)
    {
        $analytics = $performanceService->getAnalytics([
            'range'      => $request->query('range', '30'),
            'start_date' => $request->query('start_date'),
            'end_date'   => $request->query('end_date'),
        ]);

        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json([
                'success' => true,
                'data'    => $analytics,
            ]);
        }

        return view('analytics.performance', [
            'filters'       => $analytics['filters'],
            'kpi'           => $analytics['kpi'],
            'charts'        => $analytics['charts'],
            'topViewedFaqs' => $analytics['top_viewed_faqs'],
        ]);
    }
}
