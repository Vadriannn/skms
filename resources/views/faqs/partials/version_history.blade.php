@php
    $lineage = $versionHistory['lineage'] ?? collect();
    $versions = $versionHistory['versions'] ?? collect();
    $latestPublished = $versionHistory['latest_published'] ?? null;

    $lineageVersionMap = [];
    foreach ($lineage as $idx => $lFaq) {
        $lineageVersionMap[$lFaq->id] = $idx + 1;
    }

    $changeTypeLabels = [
        'dibuat'        => ['label' => 'Baru Dibuat',     'style' => 'background: #EEF2FF; color: #4338CA; border: 1px solid #C7D2FE;'],
        'diperbarui'    => ['label' => 'Diperbarui',      'style' => 'background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE;'],
        'diajukan'      => ['label' => 'Diajukan',        'style' => 'background: #FFF8EB; color: #B4690E; border: 1px solid #FDE68A;'],
        'direvisi'      => ['label' => 'Direvisi',        'style' => 'background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A;'],
        'disetujui'     => ['label' => 'Disetujui',       'style' => 'background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;'],
        'ditolak'       => ['label' => 'Ditolak',         'style' => 'background: #FDF2F2; color: #C93535; border: 1px solid #F5C6C6;'],
        'dinonaktifkan' => ['label' => 'Dinonaktifkan',   'style' => 'background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1;'],
        'digantikan'    => ['label' => 'Versi Pengganti', 'style' => 'background: #FDF2F3; color: #8B0D18; border: 1px solid #F1CFD3;'],
    ];

    $statusTexts = [
        'draf'     => 'Draf',
        'menunggu' => 'Menunggu Validasi',
        'revisi'   => 'Perlu Revisi',
        'terbit'   => 'Diterbitkan',
        'ditolak'  => 'Ditolak',
        'nonaktif' => 'Nonaktif',
    ];
@endphp

<div class="vd-detail-card" style="margin-top: 16px;">
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 12px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#8B0D18" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="1 4 1 10 7 10"></polyline>
                    <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                    <polyline points="12 7 12 12 15 15"></polyline>
                </svg>
                <h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: #1F1415;">
                    Riwayat Versi &amp; Perubahan FAQ
                </h3>
                <span style="background: #FDF2F3; color: #8B0D18; font-size: 11.5px; font-weight: 700; padding: 2px 9px; border-radius: 9999px;">
                    {{ $versions->count() }} catatan
                </span>
            </div>
            <p style="margin: 4px 0 0 0; font-size: 12.5px; color: #6B5B5D;">
                Rekaman kronologis seluruh perubahan isi, status, pelaku, serta waktu pembaruan FAQ beserta versi sebelumnya.
            </p>
        </div>
    </div>

    @if($latestPublished && $latestPublished->id !== $faq->id)
        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 10px; padding: 11px 14px; margin-bottom: 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
            <div style="font-size: 12.5px; color: #065F46;">
                <strong>Informasi Berlaku Terbaru:</strong> Terdapat versi terbaru yang sedang aktif tayang (FAQ #{{ $latestPublished->id }} &bull; v{{ $latestPublished->version_number ?? 1 }}).
            </div>
            <a href="{{ route('faqs.show', $latestPublished->id) }}" style="font-size: 12.5px; font-weight: 700; color: #047857; text-decoration: none; white-space: nowrap;">
                Buka versi berlaku &rarr;
            </a>
        </div>
    @endif

    <div style="display: flex; flex-direction: column; gap: 0;">
        @foreach($versions as $v)
            @php
                $badgeCfg = $changeTypeLabels[$v->change_type] ?? ['label' => ucfirst($v->change_type), 'style' => 'background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1;'];
                $isActiveSnapshot = $loop->first && ($latestPublished ? $v->faq_id === $latestPublished->id && $v->status === 'terbit' : $v->faq_id === $faq->id);
                $snapKey = 'ver_' . ($v->id ?: $loop->index);
                $cats = is_array($v->categories_snapshot) ? $v->categories_snapshot : [];
                $actorName = $v->changedByUser?->name ?? 'Sistem';
                $noteText = trim((string) ($v->change_note ?? ''));
                $hasActorInNote = $noteText !== '' && stripos($noteText, $actorName) !== false;
                $displayVersion = $lineageVersionMap[$v->faq_id] ?? ($v->version_number ?? 1);
            @endphp
            <div style="display: flex; gap: 14px; position: relative; padding-bottom: {{ $loop->last ? '0' : '16px' }};">
                {{-- Garis & Titik Timeline --}}
                <div style="display: flex; flex-direction: column; align-items: center; flex-shrink: 0; padding-top: 5px;">
                    <span style="width: 10px; height: 10px; border-radius: 9999px; background: {{ $isActiveSnapshot ? '#047857' : '#D4C7C9' }}; box-shadow: 0 0 0 3px {{ $isActiveSnapshot ? '#ECFDF5' : '#FAF7F7' }};"></span>
                    @if(!$loop->last)
                        <span style="width: 2px; flex: 1; background: #EFE7E8; margin-top: 6px;"></span>
                    @endif
                </div>

                {{-- Konten Catatan Versi --}}
                <div style="flex: 1; min-width: 0; border: 1px solid {{ $isActiveSnapshot ? '#CBEAD9' : '#EFE7E8' }}; background: {{ $isActiveSnapshot ? '#FAFDFB' : '#FFFFFF' }}; border-radius: 10px; padding: 12px 15px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span style="font-size: 13px; font-weight: 700; color: #1F1415;">
                                Versi {{ $displayVersion }}
                            </span>
                            <span style="padding: 2px 8px; border-radius: 9999px; font-size: 11px; font-weight: 700; {{ $badgeCfg['style'] }}">
                                {{ $badgeCfg['label'] }}
                            </span>
                            @if($isActiveSnapshot)
                                <span style="font-size: 11px; font-weight: 700; color: #047857;">
                                    &bull; Berlaku saat ini
                                </span>
                            @endif
                        </div>

                        <div style="font-size: 11.5px; color: #8A7A7C; white-space: nowrap;">
                            {{ $v->changed_at ? $v->changed_at->format('d M Y, H:i') . ' WIB' : '-' }}
                        </div>
                    </div>

                    <div style="margin-top: 6px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                        <div style="font-size: 12.5px; color: #5C4D4F; line-height: 1.45;">
                            @if($noteText !== '')
                                {{ $noteText }}@if(!$hasActorInNote) &bull; oleh <strong style="color: #1F1415;">{{ $actorName }}</strong>@endif
                            @else
                                Oleh <strong style="color: #1F1415;">{{ $actorName }}</strong>
                            @endif
                        </div>

                        <button type="button"
                                onclick="toggleVersionDetail('{{ $snapKey }}', this)"
                                style="background: none; border: none; padding: 2px 4px; font-size: 12px; font-weight: 600; color: #8B0D18; cursor: pointer; font-family: inherit; white-space: nowrap;">
                            ▸ Lihat isi
                        </button>
                    </div>

                    <div id="{{ $snapKey }}" style="display: none; margin-top: 12px; padding-top: 12px; border-top: 1px dashed #E5DCDF;">
                        <div style="font-size: 11px; font-weight: 700; color: #948486; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 4px;">
                            Pertanyaan (Versi {{ $displayVersion }})
                        </div>
                        <div style="font-size: 13.5px; font-weight: 700; color: #1F1415; margin-bottom: 8px;">
                            {{ $v->pertanyaan }}
                        </div>

                        @if(!empty($cats))
                            <div style="display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 8px;">
                                @foreach($cats as $catName)
                                    <span style="background: #F6F0F0; color: #5C4D4F; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                        {{ $catName }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div style="font-size: 11px; font-weight: 700; color: #948486; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 4px;">
                            Jawaban (Versi {{ $displayVersion }})
                        </div>
                        <div style="background: #FAF7F7; border: 1px solid #EFE7E8; border-radius: 8px; padding: 10px 12px; font-size: 13px; color: #2D2223; line-height: 1.55;">
                            {!! nl2br(e($v->jawaban)) !!}
                        </div>

                        @if(!empty($v->file_nama_asli) || !empty($v->link_video))
                            <div style="margin-top: 8px; font-size: 12px; color: #5C4D4F; display: flex; gap: 14px; flex-wrap: wrap;">
                                @if(!empty($v->file_nama_asli))
                                    <span><strong>Lampiran:</strong> {{ $v->file_nama_asli }}</span>
                                @endif
                                @if(!empty($v->link_video))
                                    <span><strong>Video:</strong> {{ $v->link_video }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@once
@push('scripts')
<script>
    function toggleVersionDetail(id, btn) {
        const panel = document.getElementById(id);
        if (!panel) return;
        const isHidden = panel.style.display === 'none';
        panel.style.display = isHidden ? 'block' : 'none';
        if (btn) {
            btn.textContent = isHidden ? '▾ Tutup isi' : '▸ Lihat isi';
        }
    }
</script>
@endpush
@endonce
