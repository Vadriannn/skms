<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peringatan Login SKMS UBAYA</title>
</head>
<body style="margin: 0; padding: 24px 16px; background-color: #ffffff; font-family: Arial, Helvetica, sans-serif; color: #222222; font-size: 14px; line-height: 1.6;">
    <div style="max-width: 640px; margin: 0 auto;">
        <p style="margin: 0 0 16px 0;">
            Halo <strong>s{{ $nrp }}</strong>,
        </p>

        <p style="margin: 0 0 14px 0;">
            <strong style="color: #8B0D18;">Peringatan :</strong> Seseorang baru saja masuk (login) ke portal <strong>SKMS UBAYA</strong> menggunakan NRP Anda (<strong>{{ $nrp }}</strong>).
        </p>

        <ul style="margin: 0 0 18px 0; padding-left: 24px;">
            <li style="margin-bottom: 4px;">
                Your account: <a href="mailto:{{ $studentEmail }}" style="color: #1155cc; text-decoration: underline;">{{ $studentEmail }}</a>
            </li>
            <li style="margin-bottom: 4px;">
                {{ $loginTime }}
            </li>
            <li style="margin-bottom: 4px;">
                Device: {{ $device }}
            </li>
            <li style="margin-bottom: 4px;">
                IP: {{ $ipAddress }}
            </li>
            @if(!empty($facultyName) && !empty($studyProgramName))
                <li style="margin-bottom: 4px;">
                    Identitas Akademik: {{ $facultyName }} &ndash; {{ $studyProgramName }}@if($angkatan) (Angkatan {{ $angkatan }})@endif
                </li>
            @endif
        </ul>

        <p style="margin: 0 0 14px 0;">
            Jika ini memang Anda, maka Anda tidak perlu melakukan tindakan apa pun.
        </p>

        <p style="margin: 0 0 14px 0;">
            Jika Anda tidak mengenali aktivitas login ini, harap segera hubungi Admin SKMS UBAYA atau amankan akun mahasiswa UBAYA Anda.
        </p>

        <p style="margin: 24px 0 0 0; font-size: 12px; color: #666666; border-top: 1px solid #eeeeee; padding-top: 12px;">
            Email peringatan ini dikirim otomatis oleh sistem <strong>SKMS UBAYA</strong>. Mohon tidak membalas email ini.
        </p>
    </div>
</body>
</html>
