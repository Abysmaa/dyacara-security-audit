# Security Audit & Hardening — Dyacara Web Application

**Stack:** Laravel 12 • Filament v3 • PHP 8.4 • PHPUnit  
**Metodologi:** White-box Code Review (67 Routes) + Manual Verification (OWASP Top 10) + Automated Regression Testing  
**Status:** Selesai — 47 Automated Tests Passed (160 Assertions)

## Ringkasan Hasil Audit

| Metrik | Hasil |
| :--- | :--- |
| **Temuan Teridentifikasi** | 6 Temuan (2 Sedang, 1 Rendah/Sedang Deploy, 3 Rendah) |
| **Temuan Diperbaiki & Lulus Uji Ulang** | 4 Temuan (`DYA-01`, `DYA-02`, `DYA-05`, `DYA-06`) |
| **Hardening View & Checklist Deploy** | 2 Temuan (`DYA-03`, `DYA-04`) |
| **Kontrol Keamanan Terverifikasi** | 7 Kontrol + 1 Uji Tambahan (Anti-Tampering, IDOR, Upload, RBAC, XSS) |
| **Automated Test Suite** | `47 passed` (`160 assertions`) |

## Peta Temuan & Perbaikan (DYA-01 – DYA-06)

| ID | Celah / Risiko | Tingkat Risiko | Perbaikan & Branch Git | Verifikasi |
| :--- | :--- | :--- | :--- | :--- |
| **DYA-01** | `POST /login` tanpa rate limiting | Sedang | `throttle:5,1` pada `routes/web.php` (`fix/login-throttle`) | HTTP `429` pada percobaan ke-6 |
| **DYA-02** | 44 berkas bukti bayar lama di disk `public` + fallback publik | Sedang | Migrasi ke disk `private` & hapus fallback (`fix/payment-proof-legacy`) | Akses anonim `/storage/...` ditolak `403` |
| **DYA-03** | `APP_DEBUG=true` berisiko saat deploy | Rendah (Lokal) / Sedang (Deploy) | Pembuatan `DEPLOYMENT-CHECKLIST.md` (`fix/debug-checklist`) | Checklist produksi terdokumentasi |
| **DYA-04** | Render deskripsi mentah di `home.blade.php` | Rendah | Ubah ke `{!! $event->sanitized_description !!}` (`fix/home-sanitized-description`) | Konsistensi sanitasi output |
| **DYA-05** | `is_admin` berada dalam `$fillable` model `User` | Rendah | Hapus dari `$fillable` + `forceFill()` di Filament (`fix/user-fillable`) | Lulus 3 automated registration tests |
| **DYA-06** | Header keamanan HTTP belum terpasang | Rendah | Middleware `SecurityHeaders` & hapus `X-Powered-By` (`fix/security-headers`) | Terverifikasi via `curl -I` |

## Bukti Perbaikan (Before vs After)

### 1. Proteksi Brute-Force Login (`DYA-01`)
| Sebelum (`302` Tanpa Batas) | Sesudah (`429 Too Many Requests`) |
| :---: | :---: |
| ![Before Login Throttle](evidence/before-after/T01-login-tanpa-throttle.png) | ![After Login Throttle](evidence/before-after/T01-login-throttle-sesudah-429.png) |

### 2. Isolasi Berkas Bukti Pembayaran (`DYA-02` / `T12`)
| Sebelum (`200` Terbuka Publik) | Sesudah (`403 Forbidden`) |
| :---: | :---: |
| ![Before Storage Link](evidence/before-after/T12-storage-link-aktif-sebelum.png) | ![After Storage Link](evidence/before-after/T02-storage-anonim-sesudah-403.png) |

## Dokumen Lengkap
* [Laporan Audit & Verifikasi Keamanan Lengkap (PDF)](docs/LAPORAN-KEAMANAN-DYACARA.pdf)
* [Checklist Hardening Deployment](DEPLOYMENT-CHECKLIST.md)