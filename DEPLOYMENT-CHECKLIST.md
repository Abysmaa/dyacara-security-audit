# Deployment Security Checklist - DYA-03

Gunakan checklist ini sebelum rilis atau perubahan konfigurasi produksi.

## A. Environment

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL` menggunakan domain HTTPS yang benar
- [ ] `expose_php = Off` pada PHP-FPM/PHP CLI
- [ ] Secret dan credential disimpan di secret manager atau environment, bukan source code
- [ ] `.env` dan direktori penyimpanan privat tidak dapat diakses web

## B. Cache dan Build

- [ ] Jalankan `php artisan config:cache`
- [ ] Jalankan `php artisan route:cache`
- [ ] Jalankan `php artisan view:cache`
- [ ] Jalankan `php artisan optimize`
- [ ] Pastikan `storage/app/private` tidak dipublikasikan

## C. File dan Storage

- [ ] Jangan jalankan `php artisan storage:link` kecuali semua target benar-benar aman
- [ ] Jalankan migrasi bukti lama ke disk privat
- [ ] Hapus fallback ke disk publik pada controller pembayaran
- [ ] Verifikasi `/storage/payment_proofs/*` menghasilkan `403` atau `404`
- [ ] Batasi tipe dan ukuran unggahan

## D. Sesi dan Akses

- [ ] Cookie session memakai `Secure`, `HttpOnly`, dan `SameSite`
- [ ] Logout melakukan invalidasi session
- [ ] Rute admin memakai middleware autentikasi dan otorisasi
- [ ] Akses invoice dan booking diverifikasi berdasarkan owner
- [ ] `is_admin` tidak dapat diubah melalui mass assignment

## E. Headers dan TLS

- [ ] HTTPS aktif untuk seluruh domain
- [ ] Redirect HTTP ke HTTPS aktif
- [ ] `X-Frame-Options: SAMEORIGIN`
- [ ] `X-Content-Type-Options: nosniff`
- [ ] `Referrer-Policy: strict-origin-when-cross-origin`
- [ ] Tambahkan CSP sesuai kebutuhan aplikasi
- [ ] Hilangkan header server atau PHP yang berlebihan

## F. Verifikasi Pasca-Deploy

- [ ] Jalankan halaman login dan verifikasi throttle
- [ ] Uji akses bukti sebagai anonim, user biasa, dan admin
- [ ] Uji perubahan `amount` pada invoice
- [ ] Uji akun user lintas invoice dan booking
- [ ] Jalankan automated tests
- [ ] Jalankan `composer audit` dan `npm audit` saat koneksi tersedia

## Tanda Terima

- Tanggal deploy:
- Operator:
- Lokasi/domain:
- Hasil smoke test:
