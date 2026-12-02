# Cara Mengaktifkan Login Google (OAuth 2.0)

Panduan ini membuat tombol **Masuk dengan Google** di halaman login benar-benar berfungsi.

> Singkatnya: kode aplikasinya sudah siap. Yang kurang hanya **kredensial** dari Google
> Cloud Console yang harus Anda buat sendiri (butuh akun Google Anda). Selama
> `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` kosong, tombol akan menampilkan pesan
> *"Login Google belum aktif"* — itu memang perilaku yang disengaja.

---

## 1. Buat project di Google Cloud Console

1. Buka <https://console.cloud.google.com> dan setujui terms bila diminta.
2. Klik pemilih project di bar atas → **New Project**.
3. Nama project: misal `ARAHIN Dasbor` → **Create** → tunggu lalu pilih project tersebut.

## 2. Isi OAuth consent screen (layar persetujuan)

1. Menu kiri: **APIs & Services → OAuth consent screen**.
2. User type: **External** → **Create**.
3. Isi wajib:
   - **App name**: `ARAHIN Dasbor Admin`
   - **User support email**: email Google Anda
   - **Developer contact information**: email Google Anda
4. **Save and Continue** sampai selesai (Scopes dan Test users boleh dilewati dulu).
5. Buka lagi **OAuth consent screen → Audience / Test users → + Add users**,
   masukkan **email Gmail yang akan dipakai login** (dan email dosen/penguji bila perlu).
   Selama status masih **Testing**, hanya email yang terdaftar di sini yang diizinkan masuk.

## 3. Buat OAuth Client ID

1. Menu kiri: **APIs & Services → Credentials → + Create Credentials → OAuth client ID**.
2. **Application type**: `Web application`.
3. **Name**: `ARAHIN Web`.
4. **Authorized JavaScript origins** — tambahkan:
   ```
   http://127.0.0.1:8000
   http://localhost:8000
   ```
5. **Authorized redirect URIs** — tambahkan **keduanya** (penting, agar tidak
   `redirect_uri_mismatch`):
   ```
   http://127.0.0.1:8000/auth/google/callback
   http://localhost:8000/auth/google/callback
   ```
6. **Create** → muncul **Client ID** dan **Client secret**. Salin keduanya.

## 4. Isi `.env`

Buka `D:\MK 3-B\CRUDPSAS\navigation\.env`, isi:

```env
APP_URL=http://127.0.0.1:8000

GOOGLE_CLIENT_ID=1234567890-abcdefg.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-xxxxxxxxxxxxxxxx
GOOGLE_REDIRECT_URI=
```

- `GOOGLE_REDIRECT_URI` **biarkan kosong** — aplikasi otomatis memakai
  `APP_URL + /auth/google/callback`.
- Tanpa tanda kutip, tanpa spasi setelah `=`.

## 5. Bersihkan cache konfigurasi & cek

```bash
cd "D:\MK 3-B\CRUDPSAS\navigation"
php artisan config:clear
php artisan google:cek
```

Hasil yang diharapkan:

```
GOOGLE_CLIENT_ID     : terisi (72 karakter)
GOOGLE_CLIENT_SECRET : terisi (35 karakter)
Redirect URI         : http://127.0.0.1:8000/auth/google/callback
Status               : SIAP
```

## 6. Coba login

```bash
php artisan serve
```

Buka <http://127.0.0.1:8000/login> → klik **Masuk dengan Google** → pilih akun Google.

- Email Google yang **sudah terdaftar** sebagai admin (`admin_user.surel`) → langsung
  ditautkan dan masuk dasbor.
- Email Google **belum terdaftar** → otomatis dibuatkan akun **Editor Data**.

> Catatan keamanan: login Google melewati PIN 2FA karena identitas sudah diverifikasi
> Google. Bila ingin **hanya** email yang sudah terdaftar yang boleh masuk (tanpa
> pendaftaran otomatis), ubah blok `else` pada
> `app/Http/Controllers/GoogleAuthController.php` (`masukSebagaiAdmin`) menjadi penolakan.

---

## Jika masih gagal — daftar masalah & solusi

| Pesan / gejala | Penyebab | Solusi |
|---|---|---|
| Google: **Error 401: invalid_client — "Klien OAuth tidak ditemukan"** | `GOOGLE_CLIENT_ID` masih bernilai contoh (`xxxx.apps.googleusercontent.com`) atau salah tempel | Jalankan `php artisan google:cek`. Nilai harus berakhiran `.apps.googleusercontent.com` dan diawali angka, mis. `123456789-abc123.apps.googleusercontent.com`. Lalu `php artisan config:clear` |
| *"Login Google belum aktif. Isi GOOGLE_CLIENT_ID…"* | `.env` masih kosong | Isi kredensial lalu `php artisan config:clear` |
| Halaman Google: **Error 400: redirect_uri_mismatch** | URI di Console ≠ yang dikirim aplikasi | Daftarkan **persis**: `http://127.0.0.1:8000/auth/google/callback` **dan** `http://localhost:8000/auth/google/callback`. Perhatikan `http` vs `https`, `127.0.0.1` vs `localhost`, dan port `8000` |
| Google: **Access blocked / app not verified** | Email Anda belum jadi *test user* | OAuth consent screen → Test users → tambahkan email tersebut |
| Google: **Access blocked — admin policy** (akun sekolah/kantor) | Admin Google Workspace melarang aplikasi pihak ketiga | Pakai akun **@gmail.com** pribadi sebagai test user, atau minta admin domain mengizinkan |
| Google: **Error 403: access_denied** | Sama seperti di atas, atau consent screen belum diisi | Lengkapi consent screen + tambahkan test user |
| Kembali ke login: *"Sesi login Google tidak valid"* | Halaman login dibuka terlalu lama (state kedaluwarsa) atau cookie sesi hilang | Ulangi klik tombolnya dari awal |
| *"Gagal memverifikasi akun Google"* | Server tidak bisa menghubungi Google (offline/proxy) | Pastikan internet aktif, coba lagi |
| Masuk tapi langsung ditolak | Akun `admin_user` berstatus nonaktif | Aktifkan di layar **Akun Admin** |
| Port berbeda (mis. 8080) | URI tidak cocok | Sesuaikan `APP_URL` dan daftarkan URI dengan port tersebut |

> **Jebakan paling sering:** menempel contoh `xxxx.apps.googleusercontent.com` dari dokumentasi,
> bukan Client ID asli. Aplikasi sekarang menolak nilai contoh itu dan menampilkan pesan jelas
> (tidak lagi melempar ke halaman error Google).

### Cek cepat tanpa membuka browser

```bash
php artisan google:cek                     # status + redirect URI
curl -I http://127.0.0.1:8000/auth/google  # harus 302 ke accounts.google.com
```

Bila `curl -I` menghasilkan `302` dengan `Location: https://accounts.google.com/...`,
berarti aplikasi sudah benar mengarahkan ke Google — sisa masalahnya ada di konfigurasi
Console (URI/consent), bukan di kode.