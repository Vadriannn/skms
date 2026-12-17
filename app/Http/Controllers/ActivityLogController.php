<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan halaman pemantauan Log Aktivitas Sistem khusus Super Admin
     * (Log Login/Logout, CRUD Data, dan Aktivitas Validasi Staf).
     */
    public function index(Request $request)
    {
        $category  = $request->query('category', 'all');
        $userId    = $request->query('user_id', '');
        $role      = $request->query('role', 'all');
        $search    = trim((string) $request->query('search', ''));
        $startDate = $request->query('start_date', '');
        $endDate   = $request->query('end_date', '');
        $perPage   = (int) $request->query('per_page', 15);

        if (!in_array($category, ['all', 'auth', 'crud', 'validasi'], true)) {
            $category = 'all';
        }
        if (!in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $countAll      = ActivityLog::count();
        $countAuth     = ActivityLog::inCategory('auth')->count();
        $countCrud     = ActivityLog::inCategory('crud')->count();
        $countValidasi = ActivityLog::inCategory('validasi')->count();

        $logs = $this->buildFilteredQuery($request, $category)
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name', 'role', 'is_active']);

        return view('activity_logs.index', compact(
            'logs',
            'users',
            'category',
            'userId',
            'role',
            'search',
            'startDate',
            'endDate',
            'perPage',
            'countAll',
            'countAuth',
            'countCrud',
            'countValidasi'
        ));
    }

    /**
     * Mengekspor log aktivitas yang sedang difilter ke file CSV.
     */
    public function export(Request $request)
    {
        $category = $request->query('category', 'all');
        if (!in_array($category, ['all', 'auth', 'crud', 'validasi'], true)) {
            $category = 'all';
        }

        $logs = $this->buildFilteredQuery($request, $category)
            ->latest('id')
            ->limit(2000)
            ->get();

        ActivityLog::log(
            Auth::user()->name . ' mengekspor rekaman log aktivitas sistem ke CSV',
            'umum'
        );

        $filename = 'log-aktivitas-skms-' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $roleLabels = [
            'super_admin' => 'Super Admin',
            'validator'   => 'Validator',
            'data_entry'  => 'Data Entry',
        ];

        $typeLabels = [
            'autentikasi' => 'Login / Logout',
            'auth'        => 'Login / Logout',
            'validasi'    => 'Validasi Staf',
            'faq'         => 'Kelola FAQ',
            'kategori'    => 'Kelola Kategori',
            'pengguna'    => 'Kelola Pengguna',
            'user'        => 'Kelola Pengguna',
            'fakultas'    => 'Kelola Fakultas & Prodi',
            'mahasiswa'   => 'Kelola Mahasiswa',
            'umum'        => 'Umum / Sistem',
            'general'     => 'Umum / Sistem',
        ];

        $callback = function () use ($logs, $roleLabels, $typeLabels) {
            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($output, ['No', 'Waktu', 'Pengguna / Staf', 'Peran', 'Modul / Kategori', 'FAQ ID', 'Detail Aktivitas']);

            foreach ($logs as $index => $log) {
                $normType = $log->normalized_type;
                fputcsv($output, [
                    $index + 1,
                    $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
                    $log->user?->name ?? 'Sistem / Tamu',
                    $log->user ? ($roleLabels[$log->user->role] ?? ucfirst($log->user->role)) : '-',
                    $typeLabels[$normType] ?? ucfirst($normType),
                    $log->faq_id ?? '-',
                    $log->aktivitas,
                ]);
            }

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Membangun query filter log aktivitas secara terpusat untuk index dan export.
     */
    private function buildFilteredQuery(Request $request, string $category): Builder
    {
        $userId    = $request->query('user_id', '');
        $role      = $request->query('role', 'all');
        $search    = trim((string) $request->query('search', ''));
        $startDate = $request->query('start_date', '');
        $endDate   = $request->query('end_date', '');

        $query = ActivityLog::with(['user', 'faq']);

        if ($category !== 'all') {
            $query->inCategory($category);
        }

        if ($userId === 'system') {
            $query->whereNull('user_id');
        } elseif ($userId !== '' && ctype_digit((string) $userId)) {
            $query->where('user_id', (int) $userId);
        }

        if (in_array($role, ['super_admin', 'validator', 'data_entry'], true)) {
            $query->whereHas('user', function (Builder $q) use ($role) {
                $q->where('role', $role);
            });
        }

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('aktivitas', 'like', "%{$search}%")
                  ->orWhere('tipe', 'like', "%{$search}%")
                  ->orWhereHas('user', function (Builder $uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('faq', function (Builder $fq) use ($search) {
                      $fq->where('pertanyaan', 'like', "%{$search}%");
                  });

                if (ctype_digit($search)) {
                    $q->orWhere('faq_id', (int) $search);
                }
            });
        }

        if (!empty($startDate)) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        return $query;
    }
}
