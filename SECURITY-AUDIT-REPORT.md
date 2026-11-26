# Laporan Audit dan Verifikasi Keamanan Dyacara

**Tanggal:** 26 November 2026  
**Objek audit:** Dyacara, Laravel 12 / Filament v3  
**Lingkungan:** Lokal, `http://127.0.0.1:8089`  
**Metodologi:** White-box code review, 14 uji keamanan manual (T01-T14), perbaikan, dan automated testing

## 1. Ringkasan Eksekutif

Audit mengidentifikasi enam temuan: dua risiko sedang, satu risiko rendah lokal/rendah hingga sedang bila dideploy, dan tiga risiko rendah. Empat temuan diperbaiki dan lulus uji ulang, satu perbaikan perlu verifikasi browser lanjutan, dan satu mitigasi dikendalikan melalui checklist deployment.

| ID | Temuan | Status | Bukti |
|---|---|---|---|
| DYA-01 | Login tanpa pembatasan percobaan | Diperbaiki, lulus uji ulang | T01 |
| DYA-02 | Bukti lama dapat diakses melalui disk publik | Diperbaiki, lulus uji ulang | T02, T12 |
| DYA-03 | `APP_DEBUG=true` pada runtime | Dimitigasi dengan checklist | T03 |
| DYA-04 | Deskripsi event menggunakan rendering mentah | Diperbaiki di Blade | T04 |
| DYA-05 | `is_admin` tercantum pada `$fillable` | Diperbaiki, lulus uji ulang | T09 |
| DYA-06 | Header keamanan HTTP belum dikonfigurasi | Diperbaiki, lulus uji ulang | T13 |

Hasil suite automated: **47 tes lulus, 160 assertions**.

## 2. Ruang Lingkup dan Keterbatasan

- Pengujian dilakukan pada salinan lokal, bukan server produksi.
- Tidak dilakukan load testing atau pemindaian infrastruktur hosting.
- `composer audit` dan `npm audit` tidak dapat dijalankan karena koneksi Packagist/npm tidak tersedia.
- Pengujian email lupa kata sandi terbatas karena mailer lokal tidak dikonfigurasi.
- DYA-04 telah diperbaiki pada template tetapi belum diverifikasi ulang di browser.
- Semua akun, data, dan tangkapan layar menggunakan data uji palsu atau disamarkan.

## 3. Hasil Uji Manual

| ID | Skenario | Hasil |
|---|---|---|
| T01 | Login throttle | Sebelum: percobaan berhasil normal; sesudah: percobaan ke-6 menghasilkan `429` |
| T02 | Bukti pembayaran privat | Akses anonim ditolak `403`; bukti resmi hanya tersedia untuk admin |
| T03 | Konfigurasi debug | `APP_DEBUG=true` terbukti di lokal; deploy wajib menonaktifkannya |
| T04 | Sanitasi deskripsi event | Nilai model kini dipakai sebagai `sanitized_description` |
| T05 | Anti-tampering amount | Parameter `amount=1` diabaikan; DP tetap dihitung dari database |
| T06 | Isolasi invoice | User B mengakses invoice User A ditolak `404` |
| T07 | Validasi upload | Teks palsu `.jpg`, file oversize, `.svg`, dan `.png` berkamuflase ditolak `422` |
| T08 | Otorisasi admin | Anonim `302`; user biasa `403`; admin `200` |
| T09 | Mass assignment `is_admin` | Tidak dapat dimodifikasi melalui registrasi |
| T10 | Throttle kontak | Percobaan ke-6 menghasilkan `429` |
| T11 | Isolasi booking | Booking hanya tampil untuk pemiliknya |
| T12 | Storage link legacy | File publik awalnya `200`, sesudah migrasi ditolak `403` |
| T13 | Header keamanan | Security headers aktif dan `X-Powered-By` dihapus |
| T14 | Invalidasi sesi logout | Akses profil setelah logout dialihkan ke login |

## 4. Detail Temuan

### DYA-01 - Login tanpa throttle

Sebelum perbaikan, 10 percobaan login salah diproses normal. Rute login sekarang memakai `throttle:5,1`; percobaan ke-6 mengembalikan HTTP `429`.

### DYA-02 - Bukti pembayaran di disk publik

Sebanyak 44 file lama dapat diakses anonim saat `storage:link` aktif. File dipindahkan ke disk privat `storage/app/private/payment_proofs/`, public disk fallback dihapus, dan `0` file lama tersisa pada lokasi publik.

### DYA-03 - APP_DEBUG aktif

Konfigurasi debug aktif pada runtime lokal. Mitigasi operasional tercantum pada [DEPLOYMENT-CHECKLIST.md](DEPLOYMENT-CHECKLIST.md).

### DYA-04 - Rendering deskripsi event

Template `home.blade.php` diperbarui untuk menggunakan nilai tersanitasi:

```blade
<p class="card-text">{!! $event->sanitized_description !!}</p>
```

### DYA-05 - Mass assignment `is_admin`

`is_admin` dihapus dari `$fillable` model `User`. Perubahan melalui Filament dilakukan secara eksplisit menggunakan `forceFill()`. Registrasi mengabaikan percobaan mass assignment.

### DYA-06 - Header keamanan

Middleware `SecurityHeaders` dikonfigurasi pada `bootstrap/app.php` dan menetapkan minimal:

- `X-Frame-Options: SAMEORIGIN`
- `X-Content-Type-Options: nosniff`
- `Referrer-Policy: strict-origin-when-cross-origin`

## 5. Kontrol yang Terverifikasi

1. Anti-tampering harga dan penghitungan DP dari database.
2. Proteksi akses lintas invoice.
3. Validasi file upload.
4. Otorisasi panel admin.
5. Throttle formulir kontak.
6. Isolasi data booking.
7. Invalidasi sesi setelah logout.

Uji tambahan pada pencarian, jalur XSS kontak, dan lupa kata sandi tidak menunjukkan temuan lain dalam batas ruang lingkup yang dapat diuji.
