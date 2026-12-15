# Fitur 5: Akun Pengunjung (Masuk & Daftar)

Pengunjung bisa membuat akun, masuk, dan keluar di website. Login pengelola tetap terpisah di `/admin/login`.

| Halaman | URL | Keterangan |
|---|---|---|
| Masuk | `/masuk` | Email + kata sandi, "Ingat saya", maks. 5 percobaan/menit |
| Daftar | `/daftar` | Nama, email, kata sandi (min. 8, huruf + angka), ulangi kata sandi, persetujuan |
| Akun Saya | `/akun` | Profil, riwayat tiket, dan riwayat keluhan milik pengunjung |
| Keluar | `POST /keluar` | Menghapus sesi |

## Aturan
- Akun yang dibuat lewat form selalu ber-role `customer`; field `role` dari form diabaikan.
- Akun admin tidak bisa masuk lewat `/masuk` (diarahkan ke Masuk Pengelola).
- Tamu yang membuka halaman khusus pengunjung (mis. `/akun`) diarahkan ke `/masuk`, lalu kembali ke halaman itu setelah masuk. Halaman `/admin/...` tetap diarahkan ke Masuk Pengelola.
- Pesanan tiket dan keluhan yang dibuat saat pengunjung sedang masuk otomatis tersimpan dengan `user_id` miliknya (diatur di `AkunServiceProvider`, file fitur lain tidak diubah), sehingga muncul di Akun Saya.
- Akun contoh: `gustijanuar@email.com` / `pengunjung123` (dari `AkunPengunjungSeeder`).

## File milik fitur ini
- `routes/fitur/akun.php`
- `app/Http/Controllers/AkunController.php`
- `app/Http/Requests/Akun/MasukRequest.php`, `DaftarRequest.php`
- `app/Providers/Fitur/AkunServiceProvider.php`
- `resources/views/components/layouts/akun.blade.php`
- `resources/views/akun/masuk.blade.php`, `daftar.blade.php`, `saya.blade.php`
- `tests/Feature/AkunTest.php`

## File fondasi yang ikut diubah
- `resources/views/components/navbar.blade.php`: tombol **Masuk**, atau inisial nama + menu Akun Saya/Keluar bila sudah masuk.
- `bootstrap/app.php`: tamu diarahkan ke halaman masuk yang sesuai (pengunjung atau pengelola).
