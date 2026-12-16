<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware SKMS Session Timeout.
 *
 * Jika pengguna tidak aktif selama 3 menit, seluruh data sesi mahasiswa pada kiosk
 * akan dibersihkan dan sesi diregenerasi agar mahasiswa berikutnya aman.
 */
class SkmsSessionTimeout
{
    /**
     * Batas waktu inaktivitas dalam detik (3 menit = 180 detik).
     */
    protected int $timeout = 180;

    public function handle(Request $request, Closure $next): Response
    {
        $lastActivity = session('skms_last_activity');

        if ($lastActivity && (time() - $lastActivity) > $this->timeout) {
            session()->forget([
                'student_name',
                'student_nrp',
                'student_faculty',
                'student_faculty_code',
                'student_study_program',
                'student_study_program_code',
                'student_angkatan',
                'helpful_faqs',
                'not_helpful_faqs',
                'viewed_faqs',
                'skms_last_activity',
                'skms_intended_url',
            ]);
            session()->regenerate();
        }

        session(['skms_last_activity' => time()]);

        return $next($request);
    }
}
