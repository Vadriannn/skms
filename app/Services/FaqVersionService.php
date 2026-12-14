<?php

namespace App\Services;

use App\Models\Faq;
use App\Models\FaqVersion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Service terpusat untuk mencatat dan mengambil riwayat versi perubahan FAQ:
 * - Menyimpan snapshot pertanyaan, jawaban, kategori, lampiran, pelaku, dan waktu perubahan.
 * - Menelusuri rantai versi antar FAQ (parent_faq_id) saat FAQ terbit diganti dengan versi baru.
 * - Menyediakan riwayat lengkap bagi Staf/Admin dan riwayat versi terbit sebelumnya bagi Mahasiswa.
 */
class FaqVersionService
{
    /**
     * Mencatat snapshot versi terbaru ke tabel faq_versions.
     */
    public function recordVersion(
        Faq $faq,
        string $changeType = 'updated',
        ?string $changeNote = null,
        ?int $userId = null
    ): FaqVersion {
        $faq->loadMissing('categories');

        $nextVersion = ((int) FaqVersion::where('faq_id', $faq->id)->max('version_number')) + 1;

        return FaqVersion::create([
            'faq_id'              => $faq->id,
            'version_number'      => $nextVersion,
            'pertanyaan'          => $faq->pertanyaan,
            'jawaban'             => $faq->jawaban,
            'categories_snapshot' => $faq->categories->pluck('nama')->values()->all(),
            'file_lampiran'       => $faq->file_lampiran,
            'file_nama_asli'      => $faq->file_nama_asli,
            'link_video'          => $faq->link_video,
            'status'              => $faq->status,
            'change_type'         => $changeType,
            'change_note'         => $changeNote,
            'changed_by'          => $userId ?? Auth::id() ?? $faq->user_id,
            'changed_at'          => now(),
        ]);
    }

    /**
     * Mengambil seluruh rantai ID FAQ yang saling terhubung (dari versi paling awal hingga versi pengganti terbaru).
     *
     * @return Collection<int, Faq> Diurutkan dari versi terlama ke versi terbaru
     */
    public function getLineageFaqs(Faq $faq): Collection
    {
        $visited = [];

        // 1. Telusuri mundur ke parent paling awal
        $ancestors = collect();
        $current = $faq;
        while ($current && $current->parent_faq_id && !in_array($current->parent_faq_id, $visited, true)) {
            $visited[] = $current->id;
            $parent = Faq::with('categories')->find($current->parent_faq_id);
            if (!$parent) {
                break;
            }
            $ancestors->prepend($parent);
            $current = $parent;
        }

        // 2. Telusuri maju ke FAQ pengganti (jika sedang melihat FAQ lama)
        $descendants = collect();
        $visitedForward = [$faq->id];
        $cursor = $faq;
        while ($cursor) {
            $child = Faq::with('categories')
                ->where('parent_faq_id', $cursor->id)
                ->orderBy('id')
                ->first();
            if (!$child || in_array($child->id, $visitedForward, true)) {
                break;
            }
            $visitedForward[] = $child->id;
            $descendants->push($child);
            $cursor = $child;
        }

        return $ancestors->push($faq)->merge($descendants)->values();
    }

    /**
     * Mengambil seluruh riwayat versi & perubahan untuk pengguna berwenang (Staf, Validator, Super Admin).
     * Menggabungkan seluruh snapshot faq_versions pada rantai FAQ (terbaru di atas).
     */
    public function getStaffVersionHistory(Faq $faq): array
    {
        $lineage = $this->getLineageFaqs($faq);
        $lineageIds = $lineage->pluck('id')->all();

        $versions = FaqVersion::with('changedByUser:id,name,role')
            ->whereIn('faq_id', $lineageIds)
            ->orderByDesc('changed_at')
            ->orderByDesc('id')
            ->get();

        // Fallback jika suatu FAQ lama belum punya baris di faq_versions
        if ($versions->isEmpty()) {
            $faq->loadMissing(['categories', 'user']);
            $fallback = collect([
                (object) [
                    'id'                  => 0,
                    'faq_id'              => $faq->id,
                    'version_number'      => $faq->version_number ?? 1,
                    'pertanyaan'          => $faq->pertanyaan,
                    'jawaban'             => $faq->jawaban,
                    'categories_snapshot' => $faq->categories->pluck('nama')->values()->all(),
                    'file_lampiran'       => $faq->file_lampiran,
                    'file_nama_asli'      => $faq->file_nama_asli,
                    'link_video'          => $faq->link_video,
                    'status'              => $faq->status,
                    'change_type'         => 'created',
                    'change_note'         => 'Snapshot versi saat ini',
                    'changedByUser'       => $faq->user,
                    'changed_at'          => $faq->updated_at ?? $faq->created_at,
                ],
            ]);
            $versions = $fallback;
        }

        $latestPublished = $lineage->last(fn (Faq $f) => $f->status === 'published');

        return [
            'lineage'          => $lineage,
            'versions'         => $versions,
            'latest_published' => $latestPublished,
        ];
    }

    /**
     * Mengambil daftar versi jawaban resmi sebelumnya yang pernah terbit untuk ditampilkan ke Mahasiswa.
     * Hanya menyertakan versi yang pernah berstatus 'published' (atau pendahulu 'inactive' yang pernah disetujui),
     * dan TIDAK menampilkan draf internal / revisi yang belum disetujui.
     */
    public function getStudentPreviousVersions(Faq $currentFaq): Collection
    {
        $lineage = $this->getLineageFaqs($currentFaq);
        $previousItems = collect();

        foreach ($lineage as $nodeFaq) {
            if ($nodeFaq->id === $currentFaq->id) {
                // Jika pada FAQ yang sama ada beberapa versi berstatus 'published', ambil selain yang paling akhir
                $publishedSnapshots = FaqVersion::where('faq_id', $nodeFaq->id)
                    ->where('status', 'published')
                    ->orderBy('version_number')
                    ->orderBy('id')
                    ->get();

                if ($publishedSnapshots->count() > 1) {
                    $publishedSnapshots->pop(); // buang versi aktif paling akhir
                    foreach ($publishedSnapshots as $snap) {
                        $previousItems->push([
                            'faq_id'        => $nodeFaq->id,
                            'pertanyaan'    => $snap->pertanyaan,
                            'jawaban'       => $snap->jawaban,
                            'categories'    => $snap->categories_snapshot ?: [],
                            'file_nama_asli'=> $snap->file_nama_asli,
                            'link_video'    => $snap->link_video,
                            'published_at'  => $snap->changed_at,
                            'archived_at'   => $nodeFaq->updated_at,
                        ]);
                    }
                }
                continue;
            }

            // Hanya tampilkan pendahulu (parent) yang lebih lama dan pernah dipublikasikan
            if ($nodeFaq->id > $currentFaq->id) {
                continue;
            }

            $publishedSnap = FaqVersion::where('faq_id', $nodeFaq->id)
                ->where('status', 'published')
                ->orderByDesc('version_number')
                ->orderByDesc('id')
                ->first();

            $wasPreviouslyPublished = $publishedSnap !== null
                || $nodeFaq->status === 'inactive'
                || $nodeFaq->reviews()->where('keputusan', 'approved')->exists();

            if ($wasPreviouslyPublished) {
                $nodeFaq->loadMissing('categories');
                $previousItems->push([
                    'faq_id'        => $nodeFaq->id,
                    'pertanyaan'    => $publishedSnap ? $publishedSnap->pertanyaan : $nodeFaq->pertanyaan,
                    'jawaban'       => $publishedSnap ? $publishedSnap->jawaban : $nodeFaq->jawaban,
                    'categories'    => $publishedSnap && !empty($publishedSnap->categories_snapshot)
                        ? $publishedSnap->categories_snapshot
                        : $nodeFaq->categories->pluck('nama')->values()->all(),
                    'file_nama_asli'=> $publishedSnap ? $publishedSnap->file_nama_asli : $nodeFaq->file_nama_asli,
                    'link_video'    => $publishedSnap ? $publishedSnap->link_video : $nodeFaq->link_video,
                    'published_at'  => $publishedSnap?->changed_at ?? $nodeFaq->created_at,
                    'archived_at'   => $nodeFaq->deactivated_at ?? $nodeFaq->updated_at,
                ]);
            }
        }

        // Beri nomor urut versi resmi (Versi 1 = paling lama) lalu tampilkan dari versi sebelumnya terbaru
        $total = $previousItems->count();
        return $previousItems
            ->values()
            ->map(function (array $item, int $index) {
                $item['version_label'] = 'Versi ' . ($index + 1);
                return $item;
            })
            ->reverse()
            ->values();
    }
}
