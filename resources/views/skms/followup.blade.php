<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertanyaan Lanjutan Tiket #{{ $ticket->id }} - SKMS UBAYA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 28px 16px 48px;
            background: #FAF8F7;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #1F1415;
            line-height: 1.6;
        }
        .container { max-width: 760px; margin: 0 auto; }
        .header-bar {
            background: #8B0D18;
            color: #FFFFFF;
            padding: 22px 26px;
            border-radius: 16px 16px 0 0;
        }
        .card-body {
            background: #FFFFFF;
            border: 1px solid #ECE4E5;
            border-top: none;
            border-radius: 0 0 16px 16px;
            padding: 26px;
            box-shadow: 0 12px 30px -12px rgba(139, 13, 24, 0.12);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .box { border-radius: 12px; padding: 16px 18px; margin-bottom: 16px; }
        .alert-success {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 18px;
        }
        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FCA5A5;
            color: #991B1B;
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 18px;
        }
        .btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            background: #8B0D18;
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }
        .btn-submit:hover { background: #6E0A13; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-bar">
            <div style="font-size: 11.5px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; opacity: 0.9;">
                SKMS UBAYA &bull; Tindak Lanjut Tiket
            </div>
            <h1 style="margin: 6px 0 0; font-size: 20px; font-weight: 800;">
                Pertanyaan Lanjutan &mdash; Tiket #{{ $ticket->id }}
            </h1>
            <div style="font-size: 13px; margin-top: 4px; opacity: 0.92;">
                NRP {{ $ticket->nrp }} ({{ $ticket->student_email }})
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif

            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 18px;">
                <span style="font-size: 12.5px; color: #6B5B5D;">
                    Diajukan {{ $ticket->created_at->format('d M Y, H:i') }}
                </span>
                @if($ticket->status === 'terjawab')
                    <span class="badge" style="background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0;">
                        &bull; Sudah Dijawab Staf
                    </span>
                @else
                    <span class="badge" style="background: #FFF4EB; color: #B4690E; border: 1px solid #F5DFB0;">
                        &bull; Menunggu Tanggapan Staf
                    </span>
                @endif
            </div>

            <!-- Pertanyaan Awal -->
            <div class="box" style="background: #FAF8F7; border: 1px solid #ECE4E5;">
                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #6B5B5D; margin-bottom: 4px;">
                    Pertanyaan Awal Anda
                </div>
                <div style="font-size: 15px; font-weight: 700; color: #1F1415;">
                    &ldquo;{{ $ticket->pertanyaan }}&rdquo;
                </div>
            </div>

            <!-- Jawaban Terakhir / FAQ Terkait -->
            @if($ticket->faq || $ticket->note || $ticket->foto_lampiran || $ticket->link_video)
                <div class="box" style="background: #FDF2F3; border: 1px solid #F1CFD3;">
                    <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #8B0D18; margin-bottom: 8px;">
                        Jawaban Staf Terakhir{{ $ticket->user ? ' (' . $ticket->user->name . ')' : '' }}
                    </div>

                    @if($ticket->faq)
                        @if($ticket->note)
                            <div style="font-size: 13px; color: #3E2F30; background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 8px; padding: 10px 12px; margin-bottom: 10px;">
                                <div style="font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: #92400E; margin-bottom: 3px;">
                                    Catatan Tambahan Staf
                                </div>
                                {!! nl2br(e($ticket->note)) !!}
                            </div>
                        @endif
                        <div style="font-size: 14px; font-weight: 700; color: #1F1415; margin-bottom: 6px;">
                            FAQ #{{ $ticket->faq->id }}: {{ $ticket->faq->pertanyaan }}
                        </div>
                        <div style="font-size: 13.5px; color: #3E2F30; background: #FFFFFF; border: 1px solid #F1CFD3; border-radius: 8px; padding: 12px 14px;">
                            {!! nl2br(e($ticket->faq->jawaban)) !!}
                        </div>
                    @else
                        @if($ticket->note)
                            <div style="font-size: 13.5px; color: #1F1415; background: #FFFFFF; border: 1px solid #F1CFD3; border-radius: 8px; padding: 12px 14px; margin-bottom: 8px;">
                                {!! nl2br(e($ticket->note)) !!}
                            </div>
                        @endif
                        @if($ticket->foto_lampiran)
                            <div style="margin-top: 8px;">
                                <a href="{{ route('skms.tiket.foto', $ticket->id) }}" target="_blank">
                                    <img src="{{ route('skms.tiket.foto', $ticket->id) }}" alt="Lampiran Foto" style="max-width: 100%; max-height: 240px; border-radius: 8px; border: 1px solid #F1CFD3;">
                                </a>
                            </div>
                        @endif
                        @if($ticket->link_video)
                            <div style="margin-top: 8px; font-size: 13px;">
                                <strong>Video Terkait:</strong>
                                <a href="{{ $ticket->link_video }}" target="_blank" style="color: #8B0D18;">{{ $ticket->link_video }}</a>
                            </div>
                        @endif
                    @endif
                </div>
            @endif

            <!-- Kronologi Tindak Lanjut (Jika Sudah Ada) -->
            @if($ticket->followups->count() > 0)
                <div style="margin-bottom: 20px;">
                    <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: #6B5B5D; margin-bottom: 10px;">
                        Kronologi Tindak Lanjut
                    </div>
                    @foreach($ticket->followups as $item)
                        <div style="padding: 12px 14px; border-radius: 10px; margin-bottom: 8px; border: 1px solid {{ $item->sender_type === 'student' ? '#E5E7EB' : '#F1CFD3' }}; background: {{ $item->sender_type === 'student' ? '#F9FAFB' : '#FFF8F8' }};">
                            <div style="font-size: 11.5px; font-weight: 700; color: {{ $item->sender_type === 'student' ? '#374151' : '#8B0D18' }}; margin-bottom: 4px;">
                                {{ $item->sender_type === 'student' ? 'Pertanyaan Lanjutan Anda' : 'Tanggapan Staf (' . ($item->user?->name ?? 'Staf SKMS') . ')' }}
                                &bull; {{ $item->created_at->format('d M Y, H:i') }}
                            </div>
                            @if($item->message)
                                <div style="font-size: 13.5px; color: #1F1415;">{!! nl2br(e($item->message)) !!}</div>
                            @endif
                            @if($item->faq)
                                <div style="font-size: 12.5px; color: #8B0D18; margin-top: 4px; font-weight: 600;">
                                    Ditautkan ke FAQ #{{ $item->faq->id }}: {{ $item->faq->pertanyaan }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Form Pertanyaan Lanjutan (Hanya Aktif Saat Status Terjawab & Belum Melebihi 2 Kali) -->
            @if($canSubmit)
                <form action="{{ $submitUrl }}" method="POST" style="border-top: 1px solid #F3ECEC; padding-top: 20px;">
                    @csrf
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 6px;">
                        <label for="followup_message" style="display: block; font-size: 14px; font-weight: 700; color: #1F1415;">
                            Ajukan Pertanyaan Lanjutan
                        </label>
                        <span style="background: #EEF2FF; color: #3730A3; border: 1px solid #C7D2FE; font-size: 11.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px;">
                            Pertanyaan lanjutan ke-{{ $studentFollowupCount + 1 }} dari maks. {{ $maxFollowups }} kali
                        </span>
                    </div>
                    <p style="font-size: 12.5px; color: #6B5B5D; margin: 0 0 12px;">
                        Jelaskan bagian mana yang belum terjawab atau masih perlu klarifikasi dari jawaban sebelumnya.
                    </p>
                    <textarea id="followup_message"
                              name="message"
                              rows="4"
                              required
                              minlength="5"
                              maxlength="2000"
                              placeholder="Tuliskan pertanyaan lanjutan Anda secara jelas..."
                              style="width: 100%; padding: 12px 14px; border: 1px solid #D5C7C8; border-radius: 10px; font-family: inherit; font-size: 13.5px; resize: vertical; margin-bottom: 10px;">{{ old('message') }}</textarea>
                    @error('message')
                        <div style="color: #DC2626; font-size: 12.5px; margin-bottom: 10px;">{{ $message }}</div>
                    @enderror

                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 6px;">
                        <span style="font-size: 12px; color: #6B5B5D;">
                            Maksimal dijawab dalam <strong>3&times;24 jam hari kerja</strong>.
                        </span>
                        <button type="submit" class="btn-submit">
                            Kirim Pertanyaan Lanjutan &rarr;
                        </button>
                    </div>
                </form>
            @elseif($limitReached)
                <div style="background: #FEF2F2; border: 1px solid #FCA5A5; border-radius: 12px; padding: 16px 18px; text-align: center;">
                    <div style="font-size: 14px; font-weight: 700; color: #991B1B; margin-bottom: 4px;">
                        Batas Maksimal Pertanyaan Lanjutan Tercapai ({{ $maxFollowups }}/{{ $maxFollowups }})
                    </div>
                    <div style="font-size: 13px; color: #6B5B5D;">
                        Anda sudah mengajukan pertanyaan lanjutan sebanyak {{ $maxFollowups }} kali pada tiket ini. Jika masih ada kendala baru, silakan cari FAQ atau ajukan pertanyaan baru melalui Beranda SKMS.
                    </div>
                </div>
            @else
                <div style="background: #FFF8EB; border: 1px solid #F5DFB0; border-radius: 12px; padding: 16px 18px; text-align: center;">
                    <div style="font-size: 14px; font-weight: 700; color: #8A4F08; margin-bottom: 4px;">
                        Pertanyaan Lanjutan Sedang Menunggu Tanggapan Staf
                    </div>
                    <div style="font-size: 13px; color: #6B5B5D;">
                        Form pertanyaan lanjutan terkunci sementara hingga staf menyelesaikan tindak lanjut tiket ini. Jawaban terbaru akan dikirim ke <strong>{{ $ticket->student_email }}</strong>.
                    </div>
                </div>
            @endif

            <div style="margin-top: 22px; text-align: center;">
                <a href="{{ route('skms.beranda') }}" style="font-size: 13px; font-weight: 600; color: #8B0D18; text-decoration: none;">
                    &larr; Kembali ke Beranda SKMS
                </a>
            </div>
        </div>
    </div>
</body>
</html>
