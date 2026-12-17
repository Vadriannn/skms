<?php

namespace App\Http\Controllers;

use App\Mail\StudentLoginAlertMail;
use App\Models\Faq;
use App\Models\Category;
use App\Models\Search;
use App\Models\FaqHelpfulVote;
use App\Models\QuestionFollowup;
use App\Models\QuestionSubmission;
use App\Services\FaqVersionService;
use App\Services\NrpValidationService;
use App\Services\TfIdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class SkmsController extends Controller
{
    /**
     * Halaman Idle / Attract Screen Kiosk Layar Sentuh SKMS UBAYA.
     * Membersihkan sesi NRP mahasiswa sebelumnya agar pengguna berikutnya mulai dari sesi baru.
     */
    public function idle()
    {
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

        return view('skms.idle');
    }

    /**
     * Tampilan form masuk/identifikasi Mahasiswa UBAYA (hanya NRP).
     */
    public function showLoginForm(Request $request)
    {
        if (session()->has('student_nrp')) {
            $intendedUrl = session()->pull('skms_intended_url');
            return $intendedUrl ? redirect($intendedUrl) : redirect()->route('skms.beranda');
        }

        if ($request->query('redirect') === 'tanya') {
            session(['skms_intended_url' => route('skms.tanya', ['from_empty' => 1])]);
        }

        return view('skms.masuk');
    }

    /**
     * Proses validasi NRP Mahasiswa (wajib 9 digit angka).
     */
    public function processLogin(Request $request, NrpValidationService $nrpValidator)
    {
        $nrp = trim((string) $request->input('nrp', ''));

        $result = $nrpValidator->validateAndParse($nrp);
        if (!$result['valid']) {
            return back()->withInput()->with('error', $result['message']);
        }

        $faculty = $result['faculty'];
        $program = $result['study_program'];
        $angkatan = $result['angkatan'];

        // Simpan data NRP, fakultas, program studi, dan angkatan dalam session
        session([
            'student_nrp'                => $nrp,
            'student_faculty'            => $faculty->nama,
            'student_faculty_code'       => $faculty->kode,
            'student_study_program'      => $program->nama,
            'student_study_program_code' => $program->kode,
            'student_angkatan'           => $angkatan,
        ]);

        // Kirim email peringatan login ke s{nrp}@student.ubaya.ac.id
        // Cooldown 45 menit per kombinasi NRP + IP + perangkat (User-Agent)
        $studentEmail = "s{$nrp}@student.ubaya.ac.id";
        $loginTime    = now('Asia/Jakarta')->format('l, j F Y, g:i A') . ' WIB';
        $device       = $request->userAgent() ?: 'Tidak diketahui';
        $ipAddress    = $request->ip() ?: 'Tidak diketahui';
        $cooldownKey  = 'skms_login_alert_cooldown:' . sha1($nrp . '|' . $ipAddress . '|' . $device);

        if (!Cache::has($cooldownKey)) {
            try {
                Mail::to($studentEmail)->send(new StudentLoginAlertMail(
                    nrp: $nrp,
                    studentEmail: $studentEmail,
                    loginTime: $loginTime,
                    device: $device,
                    ipAddress: $ipAddress,
                    facultyName: $faculty->nama,
                    studyProgramName: $program->nama,
                    angkatan: $angkatan,
                ));
                Cache::put($cooldownKey, true, now()->addMinutes(45));
                Log::info("Email peringatan login SKMS dikirim ke {$studentEmail} (IP: {$ipAddress})");
            } catch (\Throwable $e) {
                Log::warning("Gagal mengirim email peringatan login ke {$studentEmail}: " . $e->getMessage());
            }
        } else {
            Log::info("Email peringatan login SKMS dilewati untuk {$studentEmail} (cooldown 45 menit aktif untuk IP & perangkat yang sama)");
        }

        $identitySummary = "{$faculty->nama} - {$program->nama} (Angkatan {$angkatan})";

        $intendedUrl = session()->pull('skms_intended_url');
        if ($intendedUrl) {
            return redirect($intendedUrl)
                ->with('success', "Berhasil masuk dengan NRP {$nrp} ({$identitySummary}). Silakan lanjutkan pengajuan pertanyaan Anda.");
        }

        return redirect()->route('skms.beranda')->with('success', "Selamat datang di SKMS UBAYA!");
    }

    /**
     * Keluar dari sesi mahasiswa.
     */
    public function logoutStudent()
    {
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
        return redirect()->route('skms.beranda')->with('info', 'Anda telah keluar dari sesi identitas mahasiswa.');
    }

    /**
     * Halaman Beranda Publik SKMS.
     * Kondisi Awal: Hanya menampilkan header, tulisan SKMS UBAYA, search bar, dan tombol login NRP.
     * Setelah Pencarian: Menampilkan hasil FAQ (TF-IDF), filter kategori combobox, dan Top FAQ di sebelah kanan.
     */
    public function index(Request $request, TfIdfService $tfIdf)
    {
        $studentNrp = session('student_nrp', null);
        $keyword    = trim((string) $request->input('search', ''));

        // Ambil filter kategori jika ada
        $selectedCategories = $request->input('categories', []);
        if (empty($selectedCategories) && $request->filled('category_id')) {
            $selectedCategories = [$request->input('category_id')];
        }
        if (!is_array($selectedCategories)) {
            $selectedCategories = $selectedCategories ? [$selectedCategories] : [];
        }
        $selectedCategories = array_map('intval', array_filter($selectedCategories));

        $results  = collect();
        $searched = false;
        $showAll  = $request->boolean('all');

        // Ambil semua kategori untuk kebutuhan filter
        $categories = Category::withCount(['faqs' => function ($q) {
            $q->where('status', 'terbit');
        }])->orderBy('nama')->get();

        // Ambil Top FAQ berdasarkan view terbanyak (digunakan di Beranda & panel kanan Pencarian)
        $topFaqs = Faq::with('categories')
            ->where('status', 'terbit')
            ->orderByDesc('views')
            ->take(5)
            ->get();

        // Mode jika user melakukan pencarian, memfilter kategori, atau memilih "Lihat semua FAQ"
        if ($keyword !== '' || !empty($selectedCategories) || $showAll) {
            $searched = true;

            if ($keyword !== '') {
                // Pencarian menggunakan TF-IDF khusus FAQ terpublikasi dengan ambang batas relevansi minimal (25%)
                // agar hasil yang hanya cocok 1 kata umum (mis. "kuliah" ~12%) tidak dianggap relevan
                // Setting Threshold
                $minRelevance = 0.25;
                $similarity = $tfIdf->checkSimilarity($keyword, $minRelevance, null, 'terbit');

                $relevantCandidates = collect($similarity['candidates'] ?? [])
                    ->filter(fn($c) => ($c['score'] ?? 0) >= $minRelevance)
                    ->values();

                if ($relevantCandidates->isNotEmpty()) {
                    $faqIds = $relevantCandidates->pluck('faq.id')->toArray();
                    $scores = $relevantCandidates->pluck('score', 'faq.id')->toArray();

                    $query = Faq::with('categories')
                        ->where('status', 'terbit')
                        ->whereIn('id', $faqIds);

                    if (!empty($selectedCategories)) {
                        $query->whereHas('categories', function ($q) use ($selectedCategories) {
                            $q->whereIn('categories.id', $selectedCategories);
                        });
                    }

                    $faqs = $query->get();

                    $results = $faqs->sortByDesc(function ($faq) use ($scores) {
                        return $scores[$faq->id] ?? 0;
                    })->values()->map(function ($faq) use ($scores) {
                        $faq->relevance_score = $scores[$faq->id] ?? 0;
                        return $faq;
                    });
                } else {
                    // Prioritas 2: TNTSearch Fuzzy Search sebagai fallback saat hasil TF-IDF kosong (toleransi typo 1-2 huruf)
                    $tntIds = [];
                    try {
                        $tntIds = Faq::search($keyword)->keys()->map(fn($id) => (int) $id)->all();
                    } catch (\Throwable $e) {
                        $tntIds = [];
                    }

                    if (!empty($tntIds)) {
                        $query = Faq::with('categories')
                            ->where('status', 'terbit')
                            ->whereIn('id', $tntIds);

                        if (!empty($selectedCategories)) {
                            $query->whereHas('categories', function ($q) use ($selectedCategories) {
                                $q->whereIn('categories.id', $selectedCategories);
                            });
                        }

                        $results = $query->get()->sortBy(function ($faq) use ($tntIds) {
                            $pos = array_search((int) $faq->id, $tntIds, true);
                            return $pos === false ? PHP_INT_MAX : $pos;
                        })->values();
                    }

                    if ($results->isEmpty()) {
                        // Prioritas 3: Fallback pencarian kata/frasa utuh (whole-word boundary) jika TF-IDF & TNTSearch kosong
                        // Mencegah pencocokan potongan kata di tengah kata lain (mis. "rektorat" tidak boleh cocok ke "Direktorat")
                        $query = Faq::with('categories')
                            ->where('status', 'terbit')
                            ->where(function ($q) use ($keyword) {
                                $q->where('pertanyaan', 'LIKE', '%' . $keyword . '%')
                                    ->orWhere('jawaban', 'LIKE', '%' . $keyword . '%');
                            });

                        if (!empty($selectedCategories)) {
                            $query->whereHas('categories', function ($q) use ($selectedCategories) {
                                $q->whereIn('categories.id', $selectedCategories);
                            });
                        }

                        $wordPattern = '/(?<![\p{L}\p{N}])' . preg_quote($keyword, '/') . '(?![\p{L}\p{N}])/iu';
                        $results = $query->orderByDesc('views')->get()->filter(function ($faq) use ($wordPattern) {
                            $haystack = strip_tags($faq->pertanyaan . ' ' . $faq->jawaban);
                            return preg_match($wordPattern, $haystack) === 1;
                        })->values();
                    }
                }

                // Catat riwayat pencarian mahasiswa (Hanya jika kata kunci tidak kosong)
                if (trim($keyword) !== '') {
                    try {
                        Search::create([
                            'nrp'        => $studentNrp ?: null,
                            'kata_kunci' => trim($keyword),
                            'faq_id'     => $results->first()?->id ?? null,
                        ]);
                    } catch (\Throwable $e) {
                        // Abaikan kesalahan pencatatan
                    }
                }
            } else {
                // Hanya filter kategori tanpa kata kunci pencarian
                $query = Faq::with('categories')
                    ->where('status', 'terbit');

                if (!empty($selectedCategories)) {
                    $query->whereHas('categories', function ($q) use ($selectedCategories) {
                        $q->whereIn('categories.id', $selectedCategories);
                    });
                }

                $results = $query->orderByDesc('views')->get();
            }
        }

        // Ambil daftar FAQ yang sudah ditandai membantu oleh pengguna ini
        $voterHash = $studentNrp
            ? hash('sha256', 'nrp_' . $studentNrp)
            : hash('sha256', 'session_' . session()->getId());

        $helpfulVotes = FaqHelpfulVote::where('voter_hash', $voterHash)->pluck('faq_id')->toArray();
        $sessionHelpful = session('helpful_faqs', []);
        $helpfulFaqs = array_values(array_unique(array_merge($helpfulVotes, $sessionHelpful)));

        return view('skms.beranda', compact(
            'results',
            'topFaqs',
            'categories',
            'keyword',
            'selectedCategories',
            'searched',
            'studentNrp',
            'helpfulFaqs'
        ));
    }

    /**
     * Halaman Detail Jawaban FAQ Mahasiswa (Image 3).
     */
    public function show(Request $request, Faq $faq, FaqVersionService $versionService)
    {
        // Jika mahasiswa membuka tautan FAQ lama yang sudah dinonaktifkan dan memiliki versi pengganti terbit, arahkan ke versi terbarunya
        if ($faq->status !== 'terbit') {
            $lineage = $versionService->getLineageFaqs($faq);
            $latestPublished = $lineage->last(fn(Faq $f) => $f->status === 'terbit');
            if ($latestPublished && $latestPublished->id !== $faq->id) {
                return redirect()->route('skms.faq.show', array_filter([
                    'faq' => $latestPublished->id,
                    'q'   => $request->query('q'),
                ]));
            }
            abort(404);
        }

        $studentNrp = session('student_nrp', null);

        // Tambah jumlah view (cegah duplikasi berulang pada sesi yang sama)
        $viewedFaqs = session('viewed_faqs', []);
        if (!in_array($faq->id, $viewedFaqs)) {
            $faq->increment('views');
            $faq->refresh();
            $viewedFaqs[] = $faq->id;
            session(['viewed_faqs' => $viewedFaqs]);
        }

        $faq->load('categories');
        $categoryIds = $faq->categories->pluck('id')->toArray();

        // Ambil FAQ terkait (kategori sama atau populer)
        $relatedFaqs = Faq::with('categories')
            ->where('status', 'terbit')
            ->where('id', '!=', $faq->id)
            ->when(!empty($categoryIds), function ($q) use ($categoryIds) {
                $q->whereHas('categories', function ($cq) use ($categoryIds) {
                    $cq->whereIn('categories.id', $categoryIds);
                });
            })
            ->orderByDesc('views')
            ->take(4)
            ->get();

        if ($relatedFaqs->count() < 3) {
            $excludeIds = array_merge([$faq->id], $relatedFaqs->pluck('id')->toArray());
            $fallbackFaqs = Faq::with('categories')
                ->where('status', 'terbit')
                ->whereNotIn('id', $excludeIds)
                ->orderByDesc('views')
                ->take(3 - $relatedFaqs->count())
                ->get();
            $relatedFaqs = $relatedFaqs->concat($fallbackFaqs);
        }

        // Cek apakah mahasiswa/pengunjung sudah menandai FAQ ini membantu atau tidak membantu
        $voterHash = $studentNrp
            ? hash('sha256', 'nrp_' . $studentNrp)
            : hash('sha256', 'session_' . session()->getId());

        $userVote = FaqHelpfulVote::where('faq_id', $faq->id)
            ->where('voter_hash', $voterHash)
            ->first();

        $sessionHelpful = session('helpful_faqs', []);
        $sessionNotHelpful = session('not_helpful_faqs', []);

        $isHelpful = ($userVote && ($userVote->vote_type ?? 'membantu') === 'membantu') || in_array($faq->id, $sessionHelpful);
        $isNotHelpful = ($userVote && ($userVote->vote_type ?? '') === 'tidak_membantu') || in_array($faq->id, $sessionNotHelpful);

        $previousVersions = $versionService->getStudentPreviousVersions($faq);

        return view('skms.detail', compact(
            'faq',
            'relatedFaqs',
            'studentNrp',
            'isHelpful',
            'isNotHelpful',
            'previousVersions'
        ));
    }

    /**
     * Endpoint untuk menambah jumlah view FAQ saat diklik/dibaca oleh pengguna.
     */
    public function incrementView(Faq $faq)
    {
        abort_if($faq->status !== 'terbit', 404);

        $viewedFaqs = session('viewed_faqs', []);
        if (!in_array($faq->id, $viewedFaqs)) {
            $faq->increment('views');
            $faq->refresh();
            $viewedFaqs[] = $faq->id;
            session(['viewed_faqs' => $viewedFaqs]);
        }

        return response()->json([
            'success' => true,
            'views'   => (int) $faq->views,
        ]);
    }

    /**
     * Endpoint interaktif untuk menandai / membatalkan tanda FAQ "Membantu 👍".
     * Mencegah manipulasi/spam angka dengan mencatat voter_hash unik di tabel faq_helpful_votes.
     * Satu identitas (NRP mahasiswa atau Guest Device) hanya bisa memberi 1 vote per FAQ.
     */
    public function toggleHelpful(Request $request, Faq $faq)
    {
        abort_if($faq->status !== 'terbit', 404);

        $nrp = session('student_nrp', null);
        $ip  = $request->ip();
        $voterHash = $nrp
            ? hash('sha256', 'nrp_' . $nrp)
            : hash('sha256', 'session_' . session()->getId());

        // Periksa apakah pemilih ini sudah pernah memberi suara pada FAQ ini
        $existingVote = FaqHelpfulVote::where('faq_id', $faq->id)
            ->where('voter_hash', $voterHash)
            ->first();

        $sessionHelpful = session('helpful_faqs', []);
        $sessionNotHelpful = session('not_helpful_faqs', []);

        if ($existingVote) {
            if (($existingVote->vote_type ?? 'membantu') === 'membantu') {
                // Batalkan vote membantu (toggle off)
                $existingVote->delete();
                if ($faq->helpful > 0) {
                    $faq->decrement('helpful');
                }
                $isHelpful = false;
                $isNotHelpful = false;
                $sessionHelpful = array_values(array_diff($sessionHelpful, [$faq->id]));
            } else {
                // Ubah pilihan dari tidak_membantu ke membantu
                $existingVote->update(['vote_type' => 'membantu']);
                if ($faq->not_helpful > 0) {
                    $faq->decrement('not_helpful');
                }
                $faq->increment('helpful');
                $isHelpful = true;
                $isNotHelpful = false;
                if (!in_array($faq->id, $sessionHelpful)) {
                    $sessionHelpful[] = $faq->id;
                }
                $sessionNotHelpful = array_values(array_diff($sessionNotHelpful, [$faq->id]));
            }
        } else {
            // Simpan vote baru "membantu"
            try {
                FaqHelpfulVote::create([
                    'faq_id'      => $faq->id,
                    'student_nrp' => $nrp ?: null,
                    'ip_address'  => $ip,
                    'voter_hash'  => $voterHash,
                    'vote_type'   => 'membantu',
                ]);
                $faq->increment('helpful');
                $isHelpful = true;
                $isNotHelpful = false;

                if (!in_array($faq->id, $sessionHelpful)) {
                    $sessionHelpful[] = $faq->id;
                }
            } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
                $isHelpful = true;
                $isNotHelpful = false;
            }
        }

        session(['helpful_faqs' => $sessionHelpful, 'not_helpful_faqs' => $sessionNotHelpful]);
        $faq->refresh();

        return response()->json([
            'success'        => true,
            'helpful'        => (int) $faq->helpful,
            'not_helpful'    => (int) $faq->not_helpful,
            'is_helpful'     => $isHelpful,
            'is_not_helpful' => $isNotHelpful,
        ]);
    }

    /**
     * Endpoint interaktif untuk menandai / membatalkan tanda FAQ "Tidak Membantu 👎".
     */
    public function toggleNotHelpful(Request $request, Faq $faq)
    {
        abort_if($faq->status !== 'terbit', 404);

        $nrp = session('student_nrp', null);
        $ip  = $request->ip();
        $voterHash = $nrp
            ? hash('sha256', 'nrp_' . $nrp)
            : hash('sha256', 'session_' . session()->getId());

        $existingVote = FaqHelpfulVote::where('faq_id', $faq->id)
            ->where('voter_hash', $voterHash)
            ->first();

        $sessionHelpful = session('helpful_faqs', []);
        $sessionNotHelpful = session('not_helpful_faqs', []);

        if ($existingVote) {
            if (($existingVote->vote_type ?? 'membantu') === 'tidak_membantu') {
                // Batalkan vote tidak membantu (toggle off)
                $existingVote->delete();
                if ($faq->not_helpful > 0) {
                    $faq->decrement('not_helpful');
                }
                $isHelpful = false;
                $isNotHelpful = false;
                $sessionNotHelpful = array_values(array_diff($sessionNotHelpful, [$faq->id]));
            } else {
                // Ubah pilihan dari membantu ke tidak_membantu
                $existingVote->update(['vote_type' => 'tidak_membantu']);
                if ($faq->helpful > 0) {
                    $faq->decrement('helpful');
                }
                $faq->increment('not_helpful');
                $isHelpful = false;
                $isNotHelpful = true;
                if (!in_array($faq->id, $sessionNotHelpful)) {
                    $sessionNotHelpful[] = $faq->id;
                }
                $sessionHelpful = array_values(array_diff($sessionHelpful, [$faq->id]));
            }
        } else {
            // Simpan vote baru "tidak_membantu"
            try {
                FaqHelpfulVote::create([
                    'faq_id'      => $faq->id,
                    'student_nrp' => $nrp ?: null,
                    'ip_address'  => $ip,
                    'voter_hash'  => $voterHash,
                    'vote_type'   => 'tidak_membantu',
                ]);
                $faq->increment('not_helpful');
                $isHelpful = false;
                $isNotHelpful = true;

                if (!in_array($faq->id, $sessionNotHelpful)) {
                    $sessionNotHelpful[] = $faq->id;
                }
            } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
                $isHelpful = false;
                $isNotHelpful = true;
            }
        }

        session(['helpful_faqs' => $sessionHelpful, 'not_helpful_faqs' => $sessionNotHelpful]);
        $faq->refresh();

        return response()->json([
            'success'        => true,
            'helpful'        => (int) $faq->helpful,
            'not_helpful'    => (int) $faq->not_helpful,
            'is_helpful'     => $isHelpful,
            'is_not_helpful' => $isNotHelpful,
        ]);
    }

    /**
     * Halaman Formulir Pengajuan Pertanyaan Baru (Question Submission / Tanya Staf) (SB-026).
     * Aturan Bisnis:
     * Formulir HANYA DAPAT DIAKSES ketika mahasiswa SUDAH melakukan pencarian dan ternyata TIDAK ADA FAQ yang relevan.
     */
    public function showQuestionForm(Request $request, TfIdfService $tfIdf)
    {
        $studentNrp = session('student_nrp', null);

        // Jika mahasiswa baru saja mengirim tiket, izinkan menampilkan kartu konfirmasi
        if (session('submitted_ticket')) {
            $prefillQuestion = '';
            $studentEmail = $studentNrp ? "s{$studentNrp}@student.ubaya.ac.id" : null;
            $myQuestions = $studentNrp
                ? QuestionSubmission::with(['faq', 'user', 'followups.user', 'followups.faq'])->where('nrp', $studentNrp)->latest()->get()
                : collect();

            return view('skms.tanya', compact(
                'studentNrp',
                'prefillQuestion',
                'studentEmail',
                'myQuestions'
            ));
        }

        $keyword = trim((string) $request->query('q', ''));
        $fromEmpty = $request->boolean('from_empty');

        // 1. Validasi: Mahasiswa harus datang dari pencarian yang tidak menemukan FAQ
        if ($keyword === '' && !$fromEmpty) {
            return redirect()
                ->route('skms.beranda')
                ->with('warning', 'Formulir pengajuan pertanyaan hanya dapat diakses setelah Anda melakukan pencarian di repositori FAQ dan tidak menemukan jawaban yang relevan.');
        }

        // 2. Validasi: Mahasiswa WAJIB masuk dengan 9 digit NRP terlebih dahulu (simpan URL tujuan agar otomatis kembali ke form pengajuan setelah login)
        if (!$studentNrp) {
            session(['skms_intended_url' => $request->fullUrl()]);

            return redirect()
                ->route('skms.login')
                ->with('info', 'Silakan masukkan 9 digit NRP Anda terlebih dahulu untuk melanjutkan pengajuan pertanyaan.');
        }

        // 3. Langsung tampilkan formulir pengajuan pertanyaan tanpa re-check ulang yang melempar balik ke pencarian
        $prefillQuestion = $keyword;
        $studentEmail = "s{$studentNrp}@student.ubaya.ac.id";

        $myQuestions = $studentNrp
            ? QuestionSubmission::with(['faq', 'user', 'followups.user', 'followups.faq'])
            ->where('nrp', $studentNrp)
            ->latest()
            ->get()
            : collect();

        return view('skms.tanya', compact(
            'studentNrp',
            'prefillQuestion',
            'studentEmail',
            'myQuestions'
        ));
    }

    /**
     * Proses penyimpanan tiket pengajuan pertanyaan baru dari Mahasiswa ke tabel question_submissions (SB-026).
     * Aturan bisnis:
     * - Mahasiswa WAJIB mengisi 9 digit NRP untuk dapat mengajukan pertanyaan (tidak boleh kosong/anonim).
     * - Jika mahasiswa sudah login NRP, NRP diambil otomatis dari sesi.
     * - Email tujuan jawaban resmi otomatis dibentuk: {nrp}@student.ubaya.ac.id.
     */
    public function submitQuestion(Request $request, NrpValidationService $nrpValidator)
    {
        $studentNrp = session('student_nrp', null);

        $requestData = $request->all();
        if ($studentNrp && empty($requestData['nrp'])) {
            $requestData['nrp'] = $studentNrp;
        }

        $validated = \Illuminate\Support\Facades\Validator::make($requestData, [
            'pertanyaan' => 'required|string|min:5|max:500',
            'nrp'        => ['required', 'regex:/^[0-9]{9}$/'],
        ], [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'pertanyaan.min'      => 'Pertanyaan minimal terdiri dari 5 karakter.',
            'pertanyaan.max'      => 'Pertanyaan maksimal 500 karakter.',
            'nrp.required'        => 'NRP mahasiswa wajib diisi untuk dapat mengajukan pertanyaan.',
            'nrp.regex'           => 'Format NRP tidak valid. NRP mahasiswa UBAYA harus terdiri dari tepat 9 digit angka (contoh: 161124013).',
        ])->validate();

        $nrp = trim($validated['nrp']);
        $nrpCheck = $nrpValidator->validateAndParse($nrp);
        if (!$nrpCheck['valid']) {
            return back()->withInput()->withErrors(['nrp' => $nrpCheck['message']]);
        }

        // Simpan sesi NRP & identitas akademik jika belum login atau NRP berbeda
        if (!session()->has('student_nrp') || session('student_nrp') !== $nrp) {
            session([
                'student_nrp'                => $nrp,
                'student_faculty'            => $nrpCheck['faculty']->nama,
                'student_faculty_code'       => $nrpCheck['faculty']->kode,
                'student_study_program'      => $nrpCheck['study_program']->nama,
                'student_study_program_code' => $nrpCheck['study_program']->kode,
                'student_angkatan'           => $nrpCheck['angkatan'],
            ]);
        }

        $submission = QuestionSubmission::create([
            'nrp'        => $nrp,
            'pertanyaan' => trim($validated['pertanyaan']),
            'status'     => 'menunggu',
        ]);

        $studentEmail = $submission->student_email;

        return redirect()
            ->route('skms.tanya')
            ->with('submitted_ticket', [
                'id'         => $submission->id,
                'nrp'        => $submission->nrp,
                'email'      => $studentEmail,
                'pertanyaan' => $submission->pertanyaan,
            ]);
    }

    /**
     * Halaman Pertanyaan Lanjutan dari Signed URL di email jawaban tiket (tanpa login ulang).
     */
    public function showFollowupForm(QuestionSubmission $questionSubmission)
    {
        if (empty($questionSubmission->nrp)) {
            abort(403, 'Pertanyaan lanjutan hanya tersedia untuk pengajuan yang mencantumkan NRP.');
        }

        $questionSubmission->load(['faq.categories', 'user', 'followups.user', 'followups.faq']);

        $studentFollowupCount = $questionSubmission->student_followup_count;
        $maxFollowups         = QuestionSubmission::MAX_STUDENT_FOLLOWUPS;
        $limitReached         = $studentFollowupCount >= $maxFollowups;
        $canSubmit            = $questionSubmission->can_submit_followup;
        $submitUrl            = URL::signedRoute('skms.tiket.followup.store', [
            'questionSubmission' => $questionSubmission->id,
        ]);

        return view('skms.followup', [
            'ticket'               => $questionSubmission,
            'canSubmit'            => $canSubmit,
            'limitReached'         => $limitReached,
            'studentFollowupCount' => $studentFollowupCount,
            'maxFollowups'         => $maxFollowups,
            'submitUrl'            => $submitUrl,
        ]);
    }

    /**
     * Simpan pertanyaan lanjutan mahasiswa dan buka kembali tiket (re-open) ke antrean staf.
     */
    public function submitFollowup(Request $request, QuestionSubmission $questionSubmission)
    {
        if (empty($questionSubmission->nrp)) {
            abort(403, 'Pertanyaan lanjutan hanya tersedia untuk pengajuan yang mencantumkan NRP.');
        }

        if ($questionSubmission->student_followup_count >= QuestionSubmission::MAX_STUDENT_FOLLOWUPS) {
            return redirect($questionSubmission->followup_url)
                ->with('error', 'Batas maksimal pertanyaan lanjutan (2 kali) untuk tiket ini telah tercapai.');
        }

        if ($questionSubmission->status !== 'terjawab') {
            return redirect($questionSubmission->followup_url)
                ->with('error', 'Pertanyaan lanjutan Anda sebelumnya masih menunggu tanggapan staf. Form terkunci sementara agar tidak terjadi duplikasi.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'message.required' => 'Detail pertanyaan lanjutan wajib diisi.',
            'message.min'      => 'Pertanyaan lanjutan minimal 5 karakter.',
            'message.max'      => 'Pertanyaan lanjutan maksimal 2000 karakter.',
        ]);

        // Simpan jawaban staf pertama ke kronologi sebelum nantinya ditimpa oleh jawaban lanjutan
        if (
            !$questionSubmission->followups()->where('sender_type', 'staff')->exists()
            && ($questionSubmission->faq_id || $questionSubmission->note || $questionSubmission->foto_lampiran || $questionSubmission->link_video)
        ) {
            QuestionFollowup::create([
                'question_submission_id' => $questionSubmission->id,
                'sender_type'            => 'staff',
                'user_id'                => $questionSubmission->user_id,
                'faq_id'                 => $questionSubmission->faq_id,
                'message'                => $questionSubmission->note ?: ($questionSubmission->faq ? 'Ditautkan ke FAQ #' . $questionSubmission->faq->id . ': ' . $questionSubmission->faq->pertanyaan : null),
                'foto_lampiran'          => $questionSubmission->foto_lampiran,
                'foto_nama_asli'         => $questionSubmission->foto_nama_asli,
                'link_video'             => $questionSubmission->link_video,
                'created_at'             => $questionSubmission->updated_at ?? now(),
                'updated_at'             => $questionSubmission->updated_at ?? now(),
            ]);
        }

        QuestionFollowup::create([
            'question_submission_id' => $questionSubmission->id,
            'sender_type'            => 'student',
            'message'                => trim($validated['message']),
        ]);

        // Re-open tiket: status kembali menunggu, tandai follow-up, dan reset patokan SLA 3x24 jam hari kerja
        $questionSubmission->update([
            'status'           => 'menunggu',
            'is_followup'      => true,
            'last_followup_at' => now(),
        ]);

        return redirect($questionSubmission->followup_url)
            ->with('success', 'Pertanyaan lanjutan Anda berhasil dikirim! Tiket #' . $questionSubmission->id . ' telah dibuka kembali dan akan ditanggapi staf maksimal dalam 3x24 jam hari kerja.');
    }
}
