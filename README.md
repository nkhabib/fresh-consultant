# Fresh Consultant — WordPress Theme

Tema WordPress responsif dan fungsional untuk **PT Fresh Galang Mandiri (Fresh Consultant)** yang mengimplementasikan 3 desain halaman utama:
1. **Program Pelatihan (Katalog)** — Hero banner, pencarian & 5 filter dropdown (`Kategori`, `Metode`, `Sertifikasi`, `Lokasi`, `Urutkan`), grid kartu `Sertifikasi` & `Non Sertifikasi`, serta pagination berbasis AJAX.
2. **Detail Pelatihan** — Hero summary, metadata strip, sticky anchor tabs (`Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`), accordion modul interaktif, tabel jadwal, sticky quick-registration form (AJAX + validasi), dan rekomendasi pelatihan terkait.
3. **Pendaftaran Pelatihan (Multi-Step)** — Formulir bertahap 3 langkah (`Kebutuhan Pelatihan` → `Data Kontak & PIC` → `Jadwal & Konfirmasi`) dengan progress bar dinamis, ringkasan data, validasi client & server, kode referensi otomatis, serta notifikasi toast sukses/gagal.

---

## Panduan Singkat untuk Developer Laravel

Jika Anda terbiasa dengan **Laravel** dan baru pertama kali menggunakan **WordPress**, berikut pemetaan konsepnya agar mudah dipahami:

| Konsep di Laravel | Padanan di Tema WordPress Ini |
|---|---|
| `routes/web.php` + Controller | Template Hierarchy (`front-page.php`, `single-pelatihan.php`, `page-pendaftaran.php`) + `functions.php` |
| `resources/views/layouts/app.blade.php` | `header.php` dan `footer.php` |
| `Model` & Migration | Custom Post Type (`pelatihan`, `pendaftaran_pelatihan`) & Taxonomies di `functions.php` |
| `DatabaseSeeder` | Fungsi `fc_seed_initial_data()` di `functions.php` (otomatis jalan saat tema diaktifkan) |
| `API / Ajax Controller` | `wp_ajax_*` & `wp_ajax_nopriv_*` di `functions.php` (`fc_ajax_filter_pelatihan`, `fc_ajax_submit_registration`) |
| `public/css` & `public/js` | `assets/css/main.css` & `assets/js/main.js` (di-load via `wp_enqueue_scripts`) |

---

## Cara Install & Menjalankan Tema

### Opsi 1: Install via LocalWP (Paling Mudah untuk Pemula WordPress)
1. Download dan install **[LocalWP](https://localwp.com/)** (gratis untuk Windows/Mac).
2. Klik **Create a new site**, beri nama misalnya `fresh-consultant`, pilih environment default, lalu buat username/password admin WordPress.
3. Setelah situs selesai dibuat, klik **WP Admin** untuk login ke dashboard WordPress (`http://fresh-consultant.local/wp-admin`).
4. Di dashboard WordPress, buka menu **Appearance → Themes → Add New → Upload Theme**.
5. Pilih file `fresh-consultant.zip` yang sudah disediakan, lalu klik **Install Now** → **Activate**.
6. **Selesai!** Saat tema diaktifkan, data contoh (12 program *Sertifikasi*, 6 program *Non Sertifikasi*, dan halaman *Pendaftaran Pelatihan*) **otomatis dibuat** sehingga tampilan langsung terisi seperti desain.

### Opsi 2: Install Manual ke Folder `wp-content/themes/` (Laragon / XAMPP / Docker)
1. Pastikan Anda sudah memiliki instalasi WordPress yang berjalan.
2. Salin folder `fresh-consultant/` ke dalam direktori:
   ```text
   <folder-wordpress>/wp-content/themes/fresh-consultant/
   ```
3. Buka **WP Admin → Appearance → Themes**, lalu klik **Activate** pada tema **Fresh Consultant**.
4. *(Opsional)* Buka **Settings → Permalinks**, pilih **Post name** (`/%postname%/`), lalu klik **Save Changes** agar URL `/pelatihan/...` dan `/pendaftaran-pelatihan/` berjalan rapi.

### Mengelola Data di Dashboard WordPress
- **Program Pelatihan**: Menu **Program Pelatihan** di sidebar kiri WP Admin untuk menambah/mengubah judul, deskripsi, gambar, serta metabox *Detail Jadwal & Sertifikasi Pelatihan* (`Tanggal`, `Tempat`, `Kota`, `Info Sertifikat`).
- **Data Pendaftar Masuk**: Setiap pengiriman form dari halaman Detail Pelatihan maupun Pendaftaran Multi-Step otomatis tersimpan ke menu **Pendaftaran Masuk** di WP Admin lengkap dengan kode referensi (`FC-YYYYMMDD-XXXX`).

---

## Penjelasan Penggunaan AI

Dalam pengerjaan task ini, AI digunakan sebagai *engineering assistant* untuk mempercepat pengembangan sekaligus menjaga kualitas kode WordPress:

1. **Analisis Desain Visual (`Design1.1.png`, `Design1.2.png`, `Design1.3.png`)**:
   - Mengekstrak palet warna (navy `#04112E`, royal blue `#12469E`, tinted slate `#F2F6FC`), tipografi, hierarki komponen, struktur grid kartu, sticky form, serta alur 3 langkah pada form pendaftaran.
2. **Pembuatan Aset Gambar Lokal**:
   - Menggunakan *AI image generation* untuk menghasilkan 3 aset foto K3 lokal (`assets/images/hero-safety.jpg`, `training-card.jpg`, `engineer-tablet.jpg`) sehingga tema dapat langsung tampil utuh secara offline tanpa ketergantungan tautan eksternal.
3. **Scaffolding Arsitektur WordPress (`functions.php` & Template)**:
   - Menyusun Custom Post Type (`pelatihan`, `pendaftaran_pelatihan`), 4 Taxonomy filter, *auto-seeder* data demo saat aktivasi tema, serta *nonce-protected* AJAX endpoints (`wp_ajax_*`) untuk filter/pagination dan penyimpanan form.
4. **Interaktivitas Frontend & Validasi (`main.css` & `main.js`)**:
   - Mengimplementasikan animasi *scroll reveal* (`IntersectionObserver`), transisi *hover* kartu, accordion kurikulum interaktif, *scroll-spy* tab detail, navigasi multi-step dengan ringkasan data, validasi sisi klien & server, spinner loading, serta notifikasi *toast* sukses/gagal.
5. **Verifikasi Kode**:
   - Melakukan pengecekan sintaks PHP (`php -l`) pada seluruh file template dan `functions.php` untuk memastikan tidak ada *syntax error* sebelum dikemas menjadi `fresh-consultant.zip`.
