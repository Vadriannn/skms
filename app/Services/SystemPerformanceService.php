<?php

namespace App\Services;

use App\Models\Category;
use App\Models\DuplicateLog;
use App\Models\Faq;
use App\Models\QuestionSubmission;
use App\Models\Review;
use App\Models\Search;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Str;

/**
 * Service untuk mengolah metrik performa sistem SKMS dan dataset grafik interaktif:
 * - Tren pencarian harian (total, terjawab, tanpa hasil/gap)
 * - Rasio duplikasi pertanyaan via TF-IDF (duplicate_logs)
 * - Distribusi status FAQ (published, pending, draft, rejected, inactive)
 * - Kinerja kategori, kepuasan feedback mahasiswa, dan penyelesaian tiket
 */
class SystemPerformanceService
{
    /**
     * Menghasilkan seluruh metrik KPI dan dataset grafik berdasarkan filter periode.
     *
     * @param array $filters [range, start_date, end_date]
     * @return array
     */
    public function getAnalytics(array $filters = []): array
    {
        $range = (string) ($filters['range'] ?? '30');
        $rawStart = $filters['start_date'] ?? null;
        $rawEnd   = $filters['end_date'] ?? null;

        if (!empty($rawStart) || !empty($rawEnd)) {
            $startDate = !empty($rawStart)
                ? Carbon::parse($rawStart)->startOfDay()
                : Carbon::parse($rawEnd)->subDays(29)->startOfDay();
            $endDate = !empty($rawEnd)
                ? Carbon::parse($rawEnd)->endOfDay()
                : Carbon::now()->endOfDay();

            if ($startDate->gt($endDate)) {
                [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
            }
            $range = 'custom';
        } else {
            $days = in_array((int) $range, [7, 14, 30, 90], true) ? (int) $range : 30;
            $range = (string) $days;
            $endDate   = Carbon::now()->endOfDay();
            $startDate = Carbon::now()->subDays($days - 1)->startOfDay();
        }

        // Batasi maksimal 120 hari untuk grafik harian agar sumbu X tetap terbaca rapi
        if ($startDate->diffInDays($endDate) > 120) {
            $startDate = $endDate->copy()->subDays(119)->startOfDay();
        }

        // 1. Tren Pencarian Harian
        $searchTrend = $this->buildSearchTrend($startDate, $endDate);

        // 2. Distribusi Status FAQ
        $faqStatus = $this->buildFaqStatusBreakdown();

        // 3. Rasio Duplikasi TF-IDF
        $duplication = $this->buildDuplicationMetrics();

        // 4. Performa Kategori
        $categories = $this->buildCategoryMetrics();

        // 5. Umpan Balik Kualitas & Tiket Mahasiswa & Aktivitas Validasi
        $feedbackAndTickets = $this->buildQualityAndTicketMetrics();

        // 6. Top 5 FAQ Terpopuler (Terbit)
        $topViewedFaqs = Faq::with('categories')
            ->where('status', 'terbit')
            ->orderByDesc('views')
            ->take(5)
            ->get();

        // KPI Ringkasan Utama
        $totalSearches = $searchTrend['summary']['total'];
        $answeredSearches = $searchTrend['summary']['answered'];
        $searchSuccessRate = $totalSearches > 0
            ? round(($answeredSearches / $totalSearches) * 100, 1)
            : 0.0;

        $totalFaqs = $faqStatus['total'];
        $publishedFaqs = $faqStatus['counts_by_key']['terbit'];
        $publishRate = $totalFaqs > 0 ? round(($publishedFaqs / $totalFaqs) * 100, 1) : 0.0;

        return [
            'filters' => [
                'range'      => $range,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date'   => $endDate->format('Y-m-d'),
                'label'      => $range === 'custom'
                    ? $startDate->format('d M Y') . ' – ' . $endDate->format('d M Y')
                    : $range . ' Hari Terakhir',
            ],
            'kpi' => [
                'total_searches'      => $totalSearches,
                'answered_searches'   => $answeredSearches,
                'gap_searches'        => $searchTrend['summary']['unanswered'],
                'search_success_rate' => $searchSuccessRate,
                'total_faqs'          => $totalFaqs,
                'published_faqs'      => $publishedFaqs,
                'pending_faqs'        => $faqStatus['counts_by_key']['menunggu'] + $faqStatus['counts_by_key']['revisi'],
                'publish_rate'        => $publishRate,
                'duplication_ratio'   => $duplication['ratio_percentage'],
                'duplicate_faq_count' => $duplication['flagged_faqs_count'],
                'avg_duplicate_score' => $duplication['avg_score_percentage'],
                'helpful_rate'        => $feedbackAndTickets['helpful_percentage'],
                'total_votes'         => $feedbackAndTickets['total_votes'],
                'total_views'         => $feedbackAndTickets['total_views'],
                'ticket_solved_rate'  => $feedbackAndTickets['ticket_solved_rate'],
                'total_tickets'       => $feedbackAndTickets['total_tickets'],
            ],
            'charts' => [
                'search_trend' => $searchTrend,
                'faq_status'   => $faqStatus,
                'duplication'  => $duplication,
                'categories'   => $categories,
                'quality'      => $feedbackAndTickets,
            ],
            'top_viewed_faqs' => $topViewedFaqs,
        ];
    }

    /**
     * Membangun dataset tren pencarian harian antara startDate dan endDate.
     */
    protected function buildSearchTrend(Carbon $startDate, Carbon $endDate): array
    {
        $searches = Search::whereBetween('created_at', [$startDate, $endDate])
            ->get(['id', 'faq_id', 'kata_kunci', 'created_at']);

        $dailyBuckets = [];
        $period = CarbonPeriod::create($startDate->copy()->startOfDay(), $endDate->copy()->startOfDay());

        foreach ($period as $date) {
            $key = $date->format('Y-m-d');
            $dailyBuckets[$key] = [
                'label'      => $date->format('d M'),
                'total'      => 0,
                'answered'   => 0,
                'unanswered' => 0,
            ];
        }

        $total = 0;
        $answered = 0;
        $unanswered = 0;

        foreach ($searches as $search) {
            if (!$search->created_at) {
                continue;
            }
            $dateKey = $search->created_at->format('Y-m-d');
            if (!isset($dailyBuckets[$dateKey])) {
                continue;
            }

            $dailyBuckets[$dateKey]['total']++;
            $total++;

            if (!empty($search->faq_id)) {
                $dailyBuckets[$dateKey]['answered']++;
                $answered++;
            } else {
                $dailyBuckets[$dateKey]['unanswered']++;
                $unanswered++;
            }
        }

        return [
            'labels'     => array_values(array_column($dailyBuckets, 'label')),
            'total'      => array_values(array_column($dailyBuckets, 'total')),
            'answered'   => array_values(array_column($dailyBuckets, 'answered')),
            'unanswered' => array_values(array_column($dailyBuckets, 'unanswered')),
            'summary'    => [
                'total'      => $total,
                'answered'   => $answered,
                'unanswered' => $unanswered,
            ],
        ];
    }

    /**
     * Membangun distribusi seluruh status FAQ.
     */
    protected function buildFaqStatusBreakdown(): array
    {
        $rawCounts = Faq::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $statuses = [
            'terbit'   => ['label' => 'Diterbitkan',       'color' => '#0F766E'],
            'menunggu' => ['label' => 'Menunggu Validasi', 'color' => '#D97706'],
            'revisi'   => ['label' => 'Perlu Revisi',      'color' => '#EA580C'],
            'draf'     => ['label' => 'Draf',              'color' => '#4F46E5'],
            'ditolak'  => ['label' => 'Ditolak',           'color' => '#C93535'],
            'nonaktif' => ['label' => 'Nonaktif',          'color' => '#64748B'],
        ];

        $labels = [];
        $counts = [];
        $colors = [];
        $countsByKey = [];
        $total = 0;

        foreach ($statuses as $key => $meta) {
            $val = (int) ($rawCounts[$key] ?? 0);
            $countsByKey[$key] = $val;
            $labels[] = $meta['label'];
            $counts[] = $val;
            $colors[] = $meta['color'];
            $total += $val;
        }

        return [
            'labels'        => $labels,
            'counts'        => $counts,
            'colors'        => $colors,
            'counts_by_key' => $countsByKey,
            'total'         => $total,
        ];
    }

    /**
     * Menghitung rasio duplikasi TF-IDF dari tabel duplicate_logs.
     */
    protected function buildDuplicationMetrics(): array
    {
        $totalFaqs = Faq::count();
        $flaggedFaqIds = DuplicateLog::distinct()->pluck('faq_id');
        $flaggedCount = $flaggedFaqIds->count();
        $uniqueCount = max(0, $totalFaqs - $flaggedCount);

        $ratioPercentage = $totalFaqs > 0
            ? round(($flaggedCount / $totalFaqs) * 100, 1)
            : 0.0;

        $avgScore = (float) (DuplicateLog::avg('score') ?? 0);
        $maxScore = (float) (DuplicateLog::max('score') ?? 0);

        $normalizePct = static function (float $val): float {
            if ($val <= 0) {
                return 0.0;
            }
            return $val <= 1 ? round($val * 100, 1) : round($val, 1);
        };

        $recentDuplicates = DuplicateLog::with(['faq:id,pertanyaan,status', 'similarFaq:id,pertanyaan,status'])
            ->orderByDesc('checked_at')
            ->orderByDesc('id')
            ->take(5)
            ->get()
            ->map(function (DuplicateLog $log) use ($normalizePct) {
                return [
                    'id'               => $log->id,
                    'faq_id'           => $log->faq_id,
                    'faq_title'        => $log->faq?->pertanyaan ?? "FAQ #{$log->faq_id}",
                    'faq_status'       => $log->faq?->status ?? '-',
                    'similar_faq_id'   => $log->similar_faq_id,
                    'similar_title'    => $log->similarFaq?->pertanyaan ?? "FAQ #{$log->similar_faq_id}",
                    'score_percentage' => $normalizePct((float) $log->score),
                    'checked_at'       => $log->checked_at ? $log->checked_at->format('d M Y, H:i') : '-',
                ];
            });

        return [
            'total_faqs'           => $totalFaqs,
            'flagged_faqs_count'   => $flaggedCount,
            'unique_faqs_count'    => $uniqueCount,
            'total_log_events'     => DuplicateLog::count(),
            'ratio_percentage'     => $ratioPercentage,
            'avg_score_percentage' => $normalizePct($avgScore),
            'max_score_percentage' => $normalizePct($maxScore),
            'labels'               => ['Unik / Aman (< 60%)', 'Terdeteksi Mirip (>= 60%)'],
            'counts'               => [$uniqueCount, $flaggedCount],
            'colors'               => ['#0F766E', '#D97706'],
            'recent_duplicates'    => $recentDuplicates,
        ];
    }

    /**
     * Menghitung sebaran FAQ terbit vs non-terbit dan total views per kategori.
     */
    protected function buildCategoryMetrics(): array
    {
        $categories = Category::with(['faqs:id,status,views'])
            ->orderBy('nama')
            ->get()
            ->map(function (Category $cat) {
                $published = $cat->faqs->where('status', 'terbit')->count();
                $other     = $cat->faqs->where('status', '!=', 'terbit')->count();
                $views     = (int) $cat->faqs->sum('views');

                return [
                    'nama'      => $cat->nama,
                    'total'     => $cat->faqs->count(),
                    'published' => $published,
                    'other'     => $other,
                    'views'     => $views,
                ];
            })
            ->sortByDesc('total')
            ->take(8)
            ->values();

        return [
            'labels'    => $categories->pluck('nama')->map(fn ($n) => Str::limit($n, 22))->all(),
            'published' => $categories->pluck('published')->all(),
            'other'     => $categories->pluck('other')->all(),
            'views'     => $categories->pluck('views')->all(),
            'has_data'  => $categories->isNotEmpty(),
        ];
    }

    /**
     * Menghitung metrik kepuasan feedback mahasiswa, tiket pertanyaan, dan keputusan review validator.
     */
    protected function buildQualityAndTicketMetrics(): array
    {
        $totalViews   = (int) Faq::sum('views');
        $helpful      = (int) Faq::sum('helpful');
        $notHelpful   = (int) Faq::sum('not_helpful');
        $totalVotes   = $helpful + $notHelpful;
        $helpfulPct   = $totalVotes > 0 ? round(($helpful / $totalVotes) * 100, 1) : 0.0;
        $unhelpfulFaqCount = Faq::unhelpful()->count();

        $ticketAnswered = QuestionSubmission::where('status', 'terjawab')->count();
        $ticketPending  = QuestionSubmission::where('status', 'menunggu')->count();
        $totalTickets   = $ticketAnswered + $ticketPending;
        $ticketRate     = $totalTickets > 0 ? round(($ticketAnswered / $totalTickets) * 100, 1) : 0.0;

        $reviewApproved = Review::where('keputusan', 'disetujui')->count();
        $reviewRevision = Review::where('keputusan', 'revisi')->count();
        $reviewRejected = Review::where('keputusan', 'ditolak')->count();

        return [
            'total_views'         => $totalViews,
            'helpful'             => $helpful,
            'not_helpful'         => $notHelpful,
            'total_votes'         => $totalVotes,
            'helpful_percentage'  => $helpfulPct,
            'unhelpful_faq_count' => $unhelpfulFaqCount,
            'ticket_answered'     => $ticketAnswered,
            'ticket_pending'      => $ticketPending,
            'total_tickets'       => $totalTickets,
            'ticket_solved_rate'  => $ticketRate,
            'reviews'             => [
                'approved' => $reviewApproved,
                'revision' => $reviewRevision,
                'rejected' => $reviewRejected,
                'total'    => $reviewApproved + $reviewRevision + $reviewRejected,
            ],
        ];
    }
}
