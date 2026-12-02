<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kode Verifikasi ARAHIN</title>
</head>
<body style="margin:0; padding:0; background:#F5F4EE; font-family:'Plus Jakarta Sans', Arial, Helvetica, sans-serif; color:#202420;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F4EE; padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px; background:#FAFAF7; border:1px solid #D8CBB5; border-radius:18px; overflow:hidden;">
                    <tr>
                        <td style="padding:22px 26px 6px 26px;">
                            <div style="font-size:19px; font-weight:700; letter-spacing:-0.02em;">ARAHIN <span style="display:inline-block; width:7px; height:7px; border-radius:50%; background:#3F6B4F;"></span></div>
                            <div style="font-size:11.5px; color:#737A73; margin-top:2px;">Dasbor Admin · Purwokerto &amp; Banyumas</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:14px 26px 0 26px;">
                            <p style="margin:0 0 8px 0; font-size:15px; font-weight:600;">Halo, {{ $nama }} 👋</p>
                            <p style="margin:0 0 18px 0; font-size:13.5px; line-height:1.6; color:#4A504A;">
                                Terima kasih sudah mendaftar. Masukkan kode berikut pada halaman verifikasi
                                untuk mengaktifkan akun admin Anda:
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 26px;">
                            <div style="background:#E5EBDD; border:1px solid #C9D6BC; border-radius:14px; padding:18px; text-align:center;">
                                <div style="font-size:34px; font-weight:700; letter-spacing:0.42em; color:#294936; font-variant-numeric:tabular-nums;">{{ $kode }}</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 26px 0 26px;">
                            <p style="margin:0 0 6px 0; font-size:12.5px; color:#737A73; line-height:1.6;">
                                Kode ini berlaku <strong>{{ $berlakuMenit }} menit</strong> sejak email dikirim.
                                Jangan bagikan kode ini kepada siapa pun.
                            </p>
                            <p style="margin:0 0 18px 0; font-size:12.5px; color:#737A73; line-height:1.6;">
                                Bila Anda tidak merasa mendaftar di ARAHIN, abaikan saja email ini.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:14px 26px; border-top:1px solid #EFECE4;">
                            <div style="font-size:11px; color:#737A73;">© {{ date('Y') }} ARAHIN · © OpenStreetMap contributors</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>