<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jawaban Pertanyaan SKMS UBAYA</title>
</head>
<body style="margin: 0; padding: 24px 16px; background-color: #FAF8F7; font-family: Arial, Helvetica, sans-serif; color: #1F1415; font-size: 14px; line-height: 1.6;">
    <div style="max-width: 620px; margin: 0 auto; background: #FFFFFF; border: 1px solid #ECE4E5; border-radius: 14px; overflow: hidden;">
        <div style="background: #8B0D18; color: #FFFFFF; padding: 20px 24px;">
            <div style="font-size: 12px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; opacity: 0.9;">
                SKMS UBAYA &bull; Student Knowledge Management System
            </div>
            <h1 style="margin: 6px 0 0; font-size: 18px; font-weight: 700;">
                Jawaban untuk Pertanyaan Anda
            </h1>
        </div>

        <div style="padding: 24px;">
            <div style="display: inline-block; background: #FDF2F3; color: #8B0D18; border: 1px solid #F1CFD3; border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 700; margin-bottom: 14px;">
                Tiket #{{ $submission->id }} &bull; NRP {{ $submission->nrp }}
            </div>

            <p style="margin: 0 0 14px;">
                Halo Ubayatizen (NRP: <strong>{{ $submission->nrp }}</strong>),
            </p>

            <p style="margin: 0 0 16px;">
                Pertanyaan yang Anda ajukan melalui portal SKMS UBAYA telah ditanggapi oleh staf kami.
            </p>

            <div style="background: #FAF8F7; border: 1px solid #ECE4E5; border-radius: 10px; padding: 14px 16px; margin-bottom: 16px;">
                <div style="font-size: 11px; font-weight: 700; color: #6B5B5D; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                    Pertanyaan {{ !empty($latestFollowup) ? 'Awal ' : '' }}yang Anda Ajukan:
                </div>
                <div style="font-weight: 700; color: #1F1415;">
                    &ldquo;{{ $submission->pertanyaan }}&rdquo;
                </div>
            </div>

            @if(!empty($previousThread) && $previousThread->count() > 0)
                <div style="background: #FAF8F7; border: 1px solid #ECE4E5; border-radius: 10px; padding: 14px 16px; margin-bottom: 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #6B5B5D; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px;">
                        Riwayat Jawaban &amp; Pertanyaan Lanjutan Sebelumnya:
                    </div>
                    @foreach($previousThread as $threadItem)
                        <div style="padding: 10px 12px; border-radius: 8px; margin-bottom: 8px; border: 1px solid {{ $threadItem->sender_type === 'student' ? '#C7D2FE' : '#F1CFD3' }}; background: {{ $threadItem->sender_type === 'student' ? '#F5F7FF' : '#FFFFFF' }};">
                            <div style="font-size: 11px; font-weight: 700; color: {{ $threadItem->sender_type === 'student' ? '#3730A3' : '#8B0D18' }}; margin-bottom: 4px;">
                                {{ $threadItem->sender_type === 'student' ? 'Pertanyaan Lanjutan Anda' : 'Jawaban Staf Sebelumnya' . ($threadItem->user ? ' (' . $threadItem->user->name . ')' : '') }}
                                @if($threadItem->created_at)
                                    &bull; {{ $threadItem->created_at->format('d M Y, H:i') }}
                                @endif
                            </div>
                            @if($threadItem->faq)
                                <div style="font-size: 12.5px; font-weight: 700; color: #1F1415; margin-bottom: 4px;">
                                    FAQ #{{ $threadItem->faq->id }}: {{ $threadItem->faq->pertanyaan }}
                                </div>
                                <div style="font-size: 12.5px; color: #3E2F30; line-height: 1.5;">
                                    {!! nl2br(e($threadItem->faq->jawaban)) !!}
                                </div>
                            @elseif($threadItem->message)
                                <div style="font-size: 13px; color: #1F1415; line-height: 1.5;">
                                    {!! nl2br(e($threadItem->message)) !!}
                                </div>
                            @endif
                            @if($threadItem->link_video)
                                <div style="font-size: 12px; margin-top: 4px;">
                                    Video: <a href="{{ $threadItem->link_video }}" target="_blank" style="color: #8B0D18;">{{ $threadItem->link_video }}</a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @elseif(!empty($latestFollowup))
                <div style="background: #F5F7FF; border: 1px solid #C7D2FE; border-radius: 10px; padding: 14px 16px; margin-bottom: 16px;">
                    <div style="font-size: 11px; font-weight: 700; color: #3730A3; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">
                        Pertanyaan Lanjutan Anda{{ $latestFollowup->created_at ? ' (' . $latestFollowup->created_at->format('d M Y, H:i') . ')' : '' }}:
                    </div>
                    <div style="font-weight: 600; color: #1F1415;">
                        &ldquo;{!! nl2br(e($latestFollowup->message)) !!}&rdquo;
                    </div>
                </div>
            @endif

            <div style="background: #FDF2F3; border: 1px solid #F1CFD3; border-radius: 10px; padding: 16px; margin-bottom: 18px;">
                <div style="font-size: 11px; font-weight: 700; color: #8B0D18; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px;">
                    {{ !empty($latestFollowup) ? 'Jawaban Terbaru Staf SKMS UBAYA' : 'Jawaban Staf SKMS UBAYA' }}{{ $submission->user ? ' (' . $submission->user->name . ')' : '' }}:
                </div>

                @if($submission->note)
                    <div style="color: #1F1415; margin-bottom: {{ ($submission->foto_lampiran || $submission->link_video) ? '12px' : '0' }};">
                        {!! nl2br(e($submission->note)) !!}
                    </div>
                @endif

                @if($submission->foto_lampiran)
                    <div style="margin-top: 8px; padding: 10px 12px; background: #FFFFFF; border: 1px solid #F1CFD3; border-radius: 8px; font-size: 13px;">
                        <strong>Lampiran Foto:</strong> {{ $submission->foto_nama_asli ?: 'Foto jawaban' }} (terlampir pada email ini / dapat dilihat pada riwayat pertanyaan di portal SKMS).
                    </div>
                @endif

                @if($submission->link_video)
                    <div style="margin-top: 8px; padding: 10px 12px; background: #FFFFFF; border: 1px solid #F1CFD3; border-radius: 8px; font-size: 13px;">
                        <strong>Tautan Video:</strong>
                        <a href="{{ $submission->link_video }}" target="_blank" style="color: #8B0D18; word-break: break-all;">{{ $submission->link_video }}</a>
                    </div>
                @endif
            </div>

            @if(!empty($followupUrl))
                <div style="margin-top: 20px; padding: 16px; background: #FFF8EB; border: 1px solid #F5DFB0; border-radius: 10px; text-align: center;">
                    <div style="font-size: 13px; font-weight: 700; color: #8A4F08; margin-bottom: 6px;">
                        Apakah jawaban di atas belum menyelesaikan permasalahan Anda?
                    </div>
                    <div style="font-size: 12.5px; color: #6B5B5D; margin-bottom: 12px;">
                        Ajukan pertanyaan lanjutan langsung pada tiket ini tanpa perlu login ulang.
                    </div>
                    <a href="{{ $followupUrl }}" target="_blank" style="display: inline-block; padding: 10px 18px; background: #8B0D18; color: #FFFFFF; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 8px;">
                        Ajukan Pertanyaan Lanjutan &rarr;
                    </a>
                </div>
            @endif

            <p style="margin: 20px 0 0; font-size: 12px; color: #6B5B5D; border-top: 1px solid #F3ECEC; padding-top: 14px;">
                Email ini dikirim otomatis oleh sistem <strong>SKMS UBAYA</strong> ke {{ $studentEmail }}. Mohon tidak membalas email ini.
            </p>
        </div>
    </div>
</body>
</html>
