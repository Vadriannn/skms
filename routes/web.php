<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\KnowledgeGapController;
use App\Http\Controllers\PerformanceAnalyticsController;
use App\Http\Controllers\QuestionSubmissionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SkmsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ValidatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('skms.beranda');
});

// ─── HALAMAN PUBLIK SKMS (Portal Mahasiswa & Beranda FAQ) ───────────────────
Route::get('/skms/idle', [SkmsController::class, 'idle'])->name('skms.idle');
Route::get('/skms/masuk', [SkmsController::class, 'showLoginForm'])->name('skms.login');
Route::post('/skms/masuk', [SkmsController::class, 'processLogin'])->middleware('throttle:6,1')->name('skms.login.post');
Route::post('/skms/keluar', [SkmsController::class, 'logoutStudent'])->name('skms.logout');

Route::middleware('skms.timeout')->group(function () {
    Route::get('/skms', [SkmsController::class, 'index'])->name('skms.beranda');
    Route::get('/skms/tanya', [SkmsController::class, 'showQuestionForm'])->name('skms.tanya');
    Route::post('/skms/tanya', [SkmsController::class, 'submitQuestion'])->middleware('throttle:6,1')->name('skms.tanya.store');
    Route::get('/skms/tiket/{questionSubmission}/foto', [QuestionSubmissionController::class, 'viewFoto'])->name('skms.tiket.foto');
    Route::get('/skms/faq/{faq}', [SkmsController::class, 'show'])->name('skms.faq.show');
    Route::get('/skms/faq/{faq}/download', [FaqController::class, 'downloadAttachment'])->name('skms.faq.download');
    Route::post('/skms/faq/{faq}/view', [SkmsController::class, 'incrementView'])->middleware('throttle:30,1')->name('skms.faq.view');
    Route::post('/skms/faq/{faq}/helpful', [SkmsController::class, 'toggleHelpful'])->middleware('throttle:20,1')->name('skms.faq.helpful');
    Route::post('/skms/faq/{faq}/not-helpful', [SkmsController::class, 'toggleNotHelpful'])->middleware('throttle:20,1')->name('skms.faq.not_helpful');
});

// ─── PERTANYAAN LANJUTAN TIKET DARI EMAIL (SIGNED URL TANPA LOGIN ULANG) ────
Route::get('/skms/tiket/{questionSubmission}/lanjutan', [SkmsController::class, 'showFollowupForm'])
    ->name('skms.tiket.followup')
    ->middleware('signed');
Route::post('/skms/tiket/{questionSubmission}/lanjutan', [SkmsController::class, 'submitFollowup'])
    ->name('skms.tiket.followup.store')
    ->middleware('signed');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Akses baca FAQ umum untuk seluruh staf (Super Admin, Validator, Data Entry)
    Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::get('/faqs/unhelpful', [FaqController::class, 'unhelpful'])->name('faqs.unhelpful');
    Route::post('/faqs/check-similarity', [FaqController::class, 'checkSimilarity'])->name('faqs.check_similarity');
    Route::get('/faqs/{faq}/download', [FaqController::class, 'downloadAttachment'])->name('faqs.download');

    // ─── PENGELOLAAN PENGAJUAN FAQ, TIKET & KNOWLEDGE GAP (Data Entry & Super Admin) ─
    Route::middleware('knowledge_gap.access')->group(function () {
        Route::get('/dashboard/data-entry', [DashboardController::class, 'dataEntry'])->name('dashboard.data_entry');

        Route::get('/faqs/submissions', [FaqController::class, 'submissions'])->name('faqs.submissions');
        Route::get('/faqs/create', [FaqController::class, 'create'])->name('faqs.create');
        Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
        Route::get('/faqs/history', [FaqController::class, 'history'])->name('faqs.history');
        Route::get('/faqs/{faq}/edit', [FaqController::class, 'edit'])->name('faqs.edit');
        Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
        Route::patch('/faqs/{faq}/unpublish', [FaqController::class, 'unpublish'])->name('faqs.unpublish');
        Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

        Route::get('/questions', [QuestionSubmissionController::class, 'index'])->name('questions.index');
        Route::get('/questions/search-faqs', [QuestionSubmissionController::class, 'searchFaqs'])->name('questions.search_faqs');
        Route::get('/questions/{questionSubmission}', [QuestionSubmissionController::class, 'show'])->name('questions.show');
        Route::post('/questions/{questionSubmission}/link-faq', [QuestionSubmissionController::class, 'linkFaq'])->name('questions.link_faq');
        Route::post('/questions/{questionSubmission}/reply-direct', [QuestionSubmissionController::class, 'replyDirect'])->name('questions.reply_direct');

        Route::get('/analytics/knowledge-gap', [KnowledgeGapController::class, 'index'])->name('analytics.knowledge_gap');
        Route::get('/analytics/knowledge-gap/export', [KnowledgeGapController::class, 'export'])->name('analytics.knowledge_gap.export');
    });

    // Detail FAQ internal (diletakkan setelah /faqs/create, /faqs/submissions, /faqs/history agar tidak tertangkap wildcard {faq})
    Route::get('/faqs/{faq}', [FaqController::class, 'show'])->name('faqs.show');

    // ─── LAPORAN & UNDUHAN RESMI (Buku Panduan PDF & Rekapitulasi Excel) ─────────
    Route::get('/reports/faq-guidebook-pdf', [ReportController::class, 'faqGuidebookPdf'])->name('reports.faq_pdf');
    Route::get('/reports/recap-excel', [ReportController::class, 'recapExcel'])->name('reports.recap_excel');

    // ─── DASBOR VISUAL METRIK PERFORMA SISTEM (Semua Staf & Super Admin) ────────
    Route::get('/analytics/performance', [PerformanceAnalyticsController::class, 'index'])->name('analytics.performance');

    // ─── PENGATURAN PROFIL PENGGUNA ─────────────────────────────────────────────
    Route::get('/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.update');

    // ─── ADMINISTRASI SISTEM (Khusus Super Admin) ───────────────────────────────
    Route::middleware('super_admin.only')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/faculties', [FacultyController::class, 'index'])->name('faculties.index');
        Route::post('/faculties', [FacultyController::class, 'store'])->name('faculties.store');
        Route::put('/faculties/{faculty}', [FacultyController::class, 'update'])->name('faculties.update');
        Route::delete('/faculties/{faculty}', [FacultyController::class, 'destroy'])->name('faculties.destroy');

        Route::post('/study-programs', [FacultyController::class, 'storeStudyProgram'])->name('study_programs.store');
        Route::put('/study-programs/{studyProgram}', [FacultyController::class, 'updateStudyProgram'])->name('study_programs.update');
        Route::delete('/study-programs/{studyProgram}', [FacultyController::class, 'destroyStudyProgram'])->name('study_programs.destroy');

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs.index');
        Route::get('/activity-logs/export', [ActivityLogController::class, 'export'])->name('activity_logs.export');

        // Endpoint uji coba email dibatasi khusus Super Admin & rate-limited
        Route::get('/test-email', function (\Illuminate\Http\Request $request) {
            $recipient = $request->query('to') ?: config('mail.from.address');

            if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => "Parameter email tujuan [{$recipient}] tidak valid. Contoh penggunaan: /test-email?to=alamat@gmail.com",
                ], 422);
            }

            $username = config('mail.mailers.smtp.username');
            $password = config('mail.mailers.smtp.password');

            if (empty($username) || $username === 'your_email@gmail.com' || empty($password) || $password === 'your_google_app_password') {
                return response()->json([
                    'status'  => 'warning',
                    'message' => 'MAIL_USERNAME atau MAIL_PASSWORD di file .env masih berupa placeholder.',
                ], 400);
            }

            try {
                \Illuminate\Support\Facades\Mail::to($recipient)->send(new \App\Mail\TestSmtpMail($recipient));
                return response()->json([
                    'status'    => 'success',
                    'message'   => "Email uji coba berhasil dikirim ke: {$recipient}",
                    'timestamp' => now()->toIso8601String(),
                ]);
            } catch (\Throwable $e) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Gagal mengirim email: ' . $e->getMessage(),
                ], 500);
            }
        })->middleware('throttle:5,1')->name('mail.test');

        Route::get('/test-faq-email', function (\Illuminate\Http\Request $request) {
            $submission = \App\Models\QuestionSubmission::latest()->first() ?? new \App\Models\QuestionSubmission([
                'id' => 1,
                'nrp' => '161124011',
                'pertanyaan' => 'Bagaimana prosedur pengajuan beasiswa prestasi dan bantuan biaya kuliah semester ini?',
                'status' => 'terjawab',
                'note' => 'Pertanyaan telah dijawab melalui panduan resmi SKMS.',
            ]);

            $faq = \App\Models\Faq::where('status', 'terbit')->latest()->first() ?? new \App\Models\Faq([
                'id' => 1,
                'pertanyaan' => 'Panduan & Prosedur Beasiswa Prestasi UBAYA',
                'jawaban' => "Pengajuan beasiswa prestasi dibuka setiap awal semester melalui Direktorat Kemahasiswaan UBAYA.\nSilakan lengkapi berkas transkrip nilai, sertifikat prestasi, dan surat rekomendasi fakultas.",
                'status' => 'terbit',
            ]);

            $scenario = $request->query('scenario', 'new_faq');
            $to = $request->query('to');

            if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
                try {
                    \Illuminate\Support\Facades\Mail::to($to)->send(new \App\Mail\FaqAnsweredMail($submission, $faq, $scenario));
                    return response()->json([
                        'status'    => 'success',
                        'message'   => "Email template resmi FaqAnsweredMail [{$scenario}] berhasil dikirim ke: {$to}!",
                        'timestamp' => now()->toIso8601String(),
                    ]);
                } catch (\Throwable $e) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Gagal mengirim email: ' . $e->getMessage(),
                    ], 500);
                }
            }

            return (new \App\Mail\FaqAnsweredMail($submission, $faq, $scenario))->render();
        })->middleware('throttle:5,1')->name('mail.test-faq');
    });

    // ─── VALIDATOR ROUTES ───────────────────────────────────────────────────────
    Route::middleware('validator.only')->group(function () {
        Route::get('/validator/dashboard', [ValidatorController::class, 'dashboard'])->name('validator.dashboard');
        Route::get('/validator/antrian', [ValidatorController::class, 'antrian'])->name('validator.antrian');
        Route::get('/validator/disetujui', [ValidatorController::class, 'disetujui'])->name('validator.disetujui');
        Route::get('/validator/semua-faq', [ValidatorController::class, 'semuaFaq'])->name('validator.semua_faq');
        Route::get('/validator/faq/{faq}', [ValidatorController::class, 'show'])->name('validator.faq.show');
        Route::post('/validator/faq/{faq}/approve', [ValidatorController::class, 'approve'])->name('validator.faq.approve');
        Route::post('/validator/faq/{faq}/revision', [ValidatorController::class, 'revision'])->name('validator.faq.revision');
        Route::post('/validator/faq/{faq}/reject', [ValidatorController::class, 'reject'])->name('validator.faq.reject');
    });
});
