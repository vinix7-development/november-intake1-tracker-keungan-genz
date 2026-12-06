<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - FinQuest</title>
</head>
<body style="margin:0; padding:30px 15px; background:#F7F4FC; font-family:Arial,sans-serif; color:#444;">
    <div style="max-width:560px; margin:auto; background:white; border-radius:18px; overflow:hidden;">

        <div style="background:#8052B8; padding:30px; text-align:center;">
            <div style="font-size:42px;">🪙</div>
            <h1 style="color:white; margin:10px 0 0;">FinQuest</h1>
            <p style="color:#EEE4FA; margin:6px 0 0;">Your Financial Journey Starts Here</p>
        </div>

        <div style="padding:35px 30px;">
            <h2 style="color:#654096;">Halo, {{ $name }}! 👋</h2>

            <p>Selamat datang di FinQuest! Kami senang kamu bergabung bersama kami.</p>

            <p>Satu langkah lagi sebelum kamu mulai mengelola keuangan dengan lebih mudah. Silakan verifikasi alamat emailmu melalui tombol berikut.</p>

            <div style="text-align:center; margin:30px 0;">
                <a href="{{ $url }}"
                   style="display:inline-block; background:#8052B8; color:white; text-decoration:none; padding:15px 30px; border-radius:10px; font-weight:bold;">
                    Verifikasi Email
                </a>
            </div>

            <p style="font-size:13px; color:#777;">Jika tombol tidak dapat diklik, salin dan tempel tautan berikut ke browser kamu:</p>

            <p style="font-size:12px; word-break:break-all; color:#8052B8;">
                <a href="{{ $url }}" style="color:#8052B8;">{{ $url }}</a>
            </p>

            <p style="font-size:13px; color:#777;">Jika kamu tidak merasa membuat akun FinQuest, abaikan email ini.</p>

            <p>Salam hangat,<br><strong>Tim FinQuest</strong></p>
        </div>

        <div style="background:#F3ECFA; padding:20px; text-align:center; color:#8B7A9E; font-size:12px;">
            © {{ date('Y') }} FinQuest. All rights reserved.
        </div>

    </div>
</body>
</html>
