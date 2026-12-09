# Meltech Solusindo — Company Profile

Aplikasi company profile **CV. Meltech Solusindo** yang dibangun ulang menjadi fullstack modern menggunakan **Laravel 13**, **Vue 3**, **Inertia.js**, **PrimeVue 4**, dan **Tailwind CSS 4**.

Seluruh konten terhubung langsung ke database MySQL — tidak ada data dummy. Data awal diambil dari aplikasi lama (profil perusahaan, produk, portofolio, proyek, layanan, testimoni, dan dokumen legalitas).

## Fitur

### Landing page (responsif)
- Beranda dengan hero, layanan unggulan, produk, portofolio, proyek, dokumentasi video (popup player), testimoni, dan CTA.
- Tentang perusahaan (visi, misi, struktur organisasi).
- Layanan beserta cakupan pekerjaan.
- Portofolio dengan filter kategori dan pencarian.
- Proyek dengan filter sektor dan halaman detail.
- Katalog produk beserta halaman detail, harga, dan unduhan brosur.
- Testimoni dan halaman legalitas.
- Formulir kontak yang tersimpan ke database.

### Panel admin (responsif)
- Login admin berbasis session.
- Dashboard bergaya *Control Center* dengan identitas Meltech: metrik konten, pulse harian, kesiapan website, distribusi portofolio, pesan terbaru, aksi cepat, dan proyek terbaru.
- CRUD: Produk, Kategori, Portofolio, Proyek, Layanan, Testimoni, Dokumen Legalitas, Video, Struktur Organisasi, Pengguna.
- Pencarian dan pengaturan jumlah data per halaman pada seluruh tabel admin.
- Sidebar dapat dibuka/ditutup dengan ikon di topbar (tersimpan di browser).
- Manajemen pesan masuk (pencarian, filter, baca, balas via email, hapus).
- Pengaturan profil perusahaan lengkap dengan unggah logo/hero/tentang.
- Pengaturan tata letak gambar: mode tampilan (penuhi bingkai / tampilkan utuh) dan posisi fokus 3×3 untuk logo, hero, gambar tentang, dan gambar struktur cadangan.
- Struktur organisasi dikelola dari menu tersendiri dan tampil sebagai bagan interaktif di halaman Tentang Kami.
- Komponen PrimeVue: **Select** (filter kategori/sektor), **InputNumber mode currency** (harga Rupiah), **DatePicker** (tanggal selesai).

## Stack

| Bagian | Teknologi |
| --- | --- |
| Backend | Laravel 13, PHP 8.2+ |
| Frontend | Vue 3, Inertia.js, PrimeVue 4, PrimeIcons |
| Styling | Tailwind CSS 4, Vite 7 |
| Database | MySQL 8 (`meltechs_solusindo`) |

## Menjalankan di Laragon

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

# Buat database `meltechs_solusindo` di MySQL, lalu:
php artisan migrate:fresh --seed
php artisan storage:link

npm run build      # produksi
# atau: npm run dev
```

Virtual host Laragon diarahkan ke folder `public/`. Sebagai fallback, file `.htaccess` di root meneruskan request ke `public/` bila document root menunjuk ke folder proyek.

Akses aplikasi di **http://meltech.test**.

## Akun Admin

| Username | Password |
| --- | --- |
| `admin` | `12345` |

> Segera ubah password melalui menu **Pengguna** setelah login pertama.

## Struktur Singkat

```
app/
  Http/Controllers/        # controller publik & admin
  Models/                  # model Eloquent + trait slug/media
  Support/Media.php        # helper unggah file ke disk public
database/
  migrations/              # skema ter-normalisasi
  seeders/                 # data nyata dari aplikasi lama
resources/
  css/app.css              # design system Tailwind
  js/Pages/                # halaman publik & admin (Inertia)
  js/Components/           # komponen bersama
routes/web.php             # seluruh rute publik & admin
legacy/                    # arsip aplikasi PHP lama (referensi)
```

## Penyimpanan Media

File unggahan disimpan pada disk `public` (`storage/app/public/uploads/...`) dan diakses melalui symlink `public/storage`. Aset statis berada di `public/images`.

## Asta Seal — Ciri Khas Aplikasi

Aplikasi ini membawa **Asta Seal**, tanda tangan khas **PT. ASTA BRATA TEKNOLOGI**: segel bintang delapan penjuru (*asta* = delapan). Penempatannya sengaja halus agar tidak mengganggu pengalaman pengguna:

| Lapisan | Bentuk tanda tangan |
| --- | --- |
| Footer publik & panel admin | Kredit "Dibuat oleh PT. ASTA BRATA TEKNOLOGI" dengan segel `AB` (berputar 45° saat disentuh). |
| Halaman login | Segel yang sama di kedua panel. |
| HTML | `<meta name="generator">` dan komentar `Asta Seal` di `resources/views/app.blade.php`. |
| HTTP | Header `X-Crafted-By` dan `X-Asta-Seal` (middleware `AstaSignature`). |
| Konsol peramban | Satu baris tanda tangan + `window.Asta` untuk kebutuhan debugging. |
| Easter egg | Ketik `asta` di luar kolom input untuk memunculkan segel sekejap (2,8 detik, tidak memblokir apa pun). |

Identitas dapat diubah lewat `.env`:

```dotenv
ASTA_CREATOR_NAME="PT. ASTA BRATA TEKNOLOGI"
ASTA_CREATOR_MONOGRAM="AB"
ASTA_CREATOR_LABEL="Dibuat oleh"
ASTA_CREATOR_URL=""
```

> Setelah mengubah `.env`, jalankan `php artisan config:clear` (atau `php artisan config:cache` untuk produksi).
