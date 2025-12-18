<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Berhasil Dikonfirmasi - Care To Share</title>
</head>

<body style="margin:0; padding:0; background-color:#f5f7fb; font-family:Arial, Helvetica, sans-serif;">

    <table align="center" width="100%" cellpadding="0" cellspacing="0"
        style="max-width:600px; background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08); margin-top:40px;">

        <!-- Header -->
        <tr>
            <td style="background:#0053a6; color:#ffffff; text-align:center; padding:25px;">
                <h2 style="margin:0; font-size:28px; font-weight:700;">Care To Share</h2>
                <p style="margin:5px 0 0; font-size:14px; opacity:.8;">Membangun jaringan dan saling berbagi</p>
            </td>
        </tr>

        <!-- Content -->
        <tr>
            <td style="padding:35px 30px;">
                <h3 style="margin:0 0 15px; font-size:22px; color:#333;">Halo {{ $name }},</h3>

                <p style="font-size:15px; color:#555; line-height:1.6;">
                    Kami dengan senang hati menginformasikan bahwa akun Anda telah berhasil
                    <strong style="color:#0053a6;">dikonfirmasi</strong> oleh tim administrasi Care To Share.
                </p>

                <p style="font-size:15px; color:#555; line-height:1.6;">
                    Sekarang Anda dapat login dan mulai menggunakan platform.
                </p>

                <div style="text-align:center; margin:30px 0;">
                    <a href="{{ url('/login') }}"
                        style="background:#0053a6; color:#ffffff; padding:12px 30px; border-radius:6px; text-decoration:none; font-weight:bold; display:inline-block;">
                        Login Sekarang
                    </a>
                </div>

                <p style="font-size:15px; color:#555; line-height:1.6;">
                    Jika Anda merasa tidak pernah melakukan permintaan ini, segera hubungi tim dukungan kami.
                </p>

                <p style="font-size:15px; color:#333; font-weight:bold;">Terima kasih,</p>
                <p style="font-size:15px; color:#333; margin-top:-10px;">Tim Care To Share</p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background:#f1f4f8; text-align:center; padding:15px; font-size:13px; color:#777;">
                © {{ date('Y') }} Care To Share. Seluruh hak cipta dilindungi.
            </td>
        </tr>
    </table>

</body>

</html>
