# 14 - Ticketin: Pemesanan dan Pengelolaan Tiket Acara

Aplikasi web untuk mencari acara, memesan tiket, membayar, dan mendapatkan e-ticket, dibuat dengan CodeIgniter 4 dan SQLite. Kebutuhan (PRD 12 poin) mengacu pada soal Week 14 di <https://github.com/Pascalllllll/PBKK-D/tree/main/Week-14>.

## Menjalankan

Butuh PHP 8.2+ (ekstensi `intl`, `mbstring`, `sqlite3`) dan Composer. Perintah untuk PowerShell:

```powershell
composer install
# hanya setelah clone (file .env belum ada):
copy .env.example .env        # lalu isi payment.serverKey dengan string acak
php spark migrate
php spark db:seed TicketinSeeder
php spark serve               # buka http://localhost:8080
```

Tes: `php vendor/bin/phpunit --no-coverage`

Semua akun contoh memakai sandi `demo1234`. Hanya untuk latihan.

| Role | Email | Halaman awal |
|---|---|---|
| Super Admin | `admin@ticketin.test` | `/portal` |
| Penyelenggara | `panitia@ticketin.test` | `/portal` |
| Petugas Tiket | `petugas@ticketin.test` | `/portal/checkin` |
| Pelanggan | `rani@mail.test` | `/` |

## Fitur dan letak kodenya

| No | Kebutuhan | Kode utama |
|---|---|---|
| 1 | Daftar, masuk, keluar, lupa/reset sandi (bcrypt, 5 percobaan per menit) | `Controllers/Auth.php` |
| 2 | Empat role, kelola pengguna, penugasan petugas | `Filters/Peran.php`, `Controllers/Portal/Pengguna.php` |
| 3 | CRUD acara, poster, status draf → review → terbit → arsip | `Controllers/Portal/Acara.php` |
| 4 | Katalog dengan pencarian, filter, urutan | `Models/AcaraModel.php` |
| 5 | Kategori tiket: harga, kuota, maks. per pesanan, periode, stop/buka | `Controllers/Portal/Tiket.php` |
| 6 | Pesanan, kode booking, batas bayar 15 menit, kuota dilepas | `Libraries/Pemesanan.php` |
| 7 | VA dan QRIS sandbox, webhook HMAC, verifikasi manual, log, bukti PDF | `Libraries/Pemesanan.php`, `Controllers/Webhook.php` |
| 8 | E-ticket per peserta dengan QR Code, unduh PDF | `Controllers/Pelanggan.php` |
| 9 | Check-in lewat kamera atau kode | `Libraries/Checkin.php` |
| 10 | Empat laporan, ekspor CSV dan PDF | `Libraries/Laporan.php` |
| 11 | Dashboard dan grafik, berbeda per role | `Controllers/Portal/Dashboard.php` |
| 12 | Biaya layanan, batas bayar, wajib review | `Controllers/Portal/Admin.php` |

Alur request: Route → Filter (CSRF, Identitas, Peran) → Controller → Library (aturan bisnis) → Model / Query Builder → SQLite.

## Keputusan penting

- **Tidak overselling.** Stok ditahan dengan `UPDATE ... WHERE kuota - dipesan - terjual >= qty`. Database yang menentukan siapa yang mendapat tiket terakhir.
- **Satu jalur pelunasan.** Webhook, verifikasi manual, dan pesanan gratis memakai fungsi yang sama, jadi stok dan e-ticket selalu konsisten.
- **Tiket sekali pakai.** `UPDATE ... WHERE status = 'valid'` membuat pemindaian kedua ditolak.
- **Data per role.** `lingkup()` membatasi penyelenggara ke acaranya dan petugas ke acara tugasnya. Akses yang tidak berhak dijawab 404.

## Simulasi webhook

Signature adalah HMAC-SHA256 dari isi body, dengan kunci `payment.serverKey`. Ganti kode dan jumlah sesuai pesanan yang sedang menunggu.

```powershell
$kunci = (Select-String '^payment.serverKey = (.+)$' .env).Matches.Groups[1].Value
$body  = '{"kode":"TKT-XXXX-XXXX","status":"paid","jumlah":75000}'
$hmac  = [Security.Cryptography.HMACSHA256]::new([Text.Encoding]::UTF8.GetBytes($kunci))
$sig   = -join ($hmac.ComputeHash([Text.Encoding]::UTF8.GetBytes($body)) | ForEach-Object { $_.ToString('x2') })
Invoke-RestMethod http://localhost:8080/webhook/pembayaran -Method Post -Body $body -Headers @{ 'X-Signature' = $sig }
```

## Keterbatasan

- Payment gateway hanya simulasi. Set `payment.sandbox = false` untuk mematikan tombol bayar.
- Belum ada server email: tautan reset sandi ditulis ke `writable/logs/`.
- Pesanan kedaluwarsa diperiksa setiap ada request, bukan lewat cron.
- Bootstrap, Chart.js, dan pemindai QR dimuat dari CDN, jadi butuh internet.
- Kamera hanya bisa dipakai lewat `localhost` atau HTTPS.
- PDF laporan dibatasi 1.000 baris. Data lengkap ada di CSV.

## Dokumentasi

### Beranda
![alt text](image.png)

### Login/Register Page
![alt text](image-1.png)

### Checkout Page
![alt text](image-2.png)

### Purchased Ticket
![alt text](image-3.png)
