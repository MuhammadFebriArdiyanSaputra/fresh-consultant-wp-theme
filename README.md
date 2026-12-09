# Fresh Consultant WordPress Theme

Tema WordPress kustom untuk situs program pelatihan PT Fresh Galang Mandiri, dibuat dari desain tiga halaman: daftar pelatihan, detail pelatihan, dan formulir pendaftaran. Proyek ini dikerjakan sebagai tes tahap pertama posisi Fullstack Website Developer.

## Fitur

- **Daftar Pelatihan** (`/pelatihan/`): hero, pencarian, lima filter (kategori, metode, sertifikasi, lokasi, urutan), dua section (Sertifikasi dan Non Sertifikasi) dengan pagination terpisah.
- **Detail Pelatihan** (`/pelatihan/nama-pelatihan/`): hero, info bar, tab yang mengikuti scroll, modul (accordion), persyaratan, fasilitas, training method, jadwal, form pendaftaran cepat di sidebar, dan pelatihan terkait.
- **Pendaftaran Pelatihan** (`/pendaftaran/`): formulir 3 langkah dengan progress bar, validasi per langkah, ringkasan, dan notifikasi sukses atau gagal.
- Semua pendaftaran tersimpan di database dan bisa dilihat di menu **Pendaftaran** pada WP Admin, dengan kolom sumber (form pendaftaran atau halaman detail).
- Responsif untuk desktop, tablet, dan mobile.

## Efek tambahan

- Header berubah saat di-scroll dan transparan di atas hero halaman Pelatihan.
- Dropdown menu, hover kartu, transisi antar langkah form, rotasi panah accordion, dan toast notifikasi.
- Tab halaman detail menyorot bagian yang sedang dilihat.
- Validasi form di browser (pesan per kolom) dan di server.
- Animasi mengikuti `prefers-reduced-motion`.

## Persyaratan

- WordPress 6.0 atau lebih baru
- PHP 7.4 atau lebih baru

Diuji pada WordPress 7.1.5 dengan PHP 8.2.29, nginx, dan MySQL 8.4 melalui Local by Flywheel.

## Cara instalasi

1. Siapkan situs WordPress. Cara termudah: Local by Flywheel, lalu buat situs baru.
2. Pasang tema. Pilih salah satu:
   - Lewat Git:
     ```bash
     cd wp-content/themes
     git clone https://github.com/MuhammadFebriArdiyanSaputra/fresh-consultant-wp-theme.git fresh-consultant
     ```
   - Lewat ZIP: unduh repo sebagai ZIP, lalu **Appearance > Themes > Add New > Upload Theme**.
3. Aktifkan tema **Fresh Consultant** di **Appearance > Themes**. Saat aktivasi, tema otomatis membuat term Sertifikasi dan Non Sertifikasi serta halaman **Pendaftaran**.
4. Buka **Settings > Permalinks**, pilih **Post name**, lalu klik **Save Changes**. Langkah ini perlu agar alamat `/pelatihan/` dan `/pendaftaran/` dikenali.
5. Buka **Tools > Demo Pelatihan**:
   - Klik **Buat data demo** (membuat 60 pelatihan contoh).
   - Klik **Isi konten detail contoh** (mengisi modul, persyaratan, fasilitas, jadwal, dan deskripsi).
6. Buka `/pelatihan/` dan coba alurnya: pilih satu kartu, lihat halaman detail, lalu daftar.

Menu navigasi bersifat opsional. Tanpa pengaturan menu, header dan footer memakai menu bawaan tema. Untuk mengaturnya sendiri, buka **Appearance > Menus** dan pilih lokasi **Primary Menu** dan **Footer Menu**. Untuk submenu Pelatihan, tautan yang cocok adalah `/pelatihan/#sertifikasi` dan `/pelatihan/#non-sertifikasi`.

## Cara mengelola konten

**Pelatihan > Tambah Baru**:

- Judul dan isi editor: tampil sebagai judul dan bagian "Tentang Pelatihan".
- Featured image: gambar kartu dan hero halaman detail. Kalau kosong, tema memakai gambar bawaan.
- Taxonomy: Kategori, Metode (Online, Offline, Hybrid), Jenis (Sertifikasi atau Non Sertifikasi), dan Lokasi.
- Kotak **Detail Pelatihan** (samping): tanggal pelaksanaan.
- Kotak **Konten Halaman Detail**: info sertifikat, tanggal selesai, modul, persyaratan, fasilitas, training method, dan jadwal. Setiap butir ditulis satu per baris. Untuk modul, awali nama kelompok dengan `##`. Untuk jadwal, pakai format `tanggal | tempat | kota`. Bagian yang dikosongkan disembunyikan beserta tabnya.

**Pendaftaran** (menu admin): daftar semua pendaftaran, dibuka untuk melihat detail dan catatan. Kolom **Sumber** menunjukkan apakah entri berasal dari form pendaftaran atau dari halaman detail pelatihan.

## Struktur tema

```
fresh-consultant/
  style.css, functions.php, index.php
  header.php, footer.php
  archive-pelatihan.php        daftar pelatihan
  single-pelatihan.php         detail pelatihan
  page-pendaftaran.php         form 3 langkah (halaman ber-slug "pendaftaran")
  template-parts/              kartu dan section pelatihan
  inc/
    helpers.php                ikon SVG, data perusahaan, utilitas
    pelatihan.php              post type, taxonomy, meta box tanggal, hook aktivasi
    pelatihan-query.php        filter, query, pagination
    pelatihan-detail.php       meta box konten detail, parser, pelatihan terkait
    registration.php           post type pendaftaran, handler form 3 langkah
    enrollment.php             handler form sidebar halaman detail
    demo-data.php              pembuat data demo (Tools > Demo Pelatihan)
  assets/css, assets/js, assets/images
```

## Keamanan

- Semua kiriman form memakai nonce, sanitasi input, dan validasi di server (bukan hanya di browser), termasuk batas panjang tiap kolom.
- Output di-escape dengan fungsi WordPress (`esc_html`, `esc_attr`, `esc_url`).
- Honeypot dan pembatasan satu kiriman per IP setiap 20 detik untuk mengurangi spam.
- Judul pelatihan pada form sidebar diambil dari database di sisi server, bukan dari kiriman form.
- Data pendaftaran disimpan pada post type non-publik (tidak tampil di frontend, REST API, atau sitemap) dan hanya terlihat di WP Admin.
- Kegagalan pengiriman email dicatat ke `error_log` tanpa menyertakan data pribadi pendaftar.
- Meta box memakai nonce dan pengecekan kapabilitas.

## Asumsi dan keterbatasan

- Desain tidak menjelaskan alur antar halaman. Asumsi saya: kartu pelatihan membuka halaman detail, tombol "Daftar Pelatihan Sekarang" membuka form 3 langkah dengan judul terisi, sedangkan form sidebar adalah pendaftaran cepat untuk pelatihan tersebut. Tombol "Hubungi Kami" membuka halaman pendaftaran.
- Desain hanya menampilkan langkah 1 dari form 3 langkah. Langkah 2 (data kontak) dan 3 (konfirmasi) adalah rancangan saya.
- Teks pada desain yang salah ketik dibetulkan ("date" menjadi "data", "Masukan" menjadi "Masukkan").
- Halaman Tentang Kami, Artikel, Aktivitas, dan Kontak tidak ada di desain, jadi tidak dibuat.
- Logo, lencana, dan gambar panel pendaftaran di-crop dari file desain. Foto hero dan gambar kartu pelatihan adalah aset contoh.
- Ikon TikTok adalah ikon sementara.
- Pengiriman email notifikasi memakai `wp_mail`. Di server sungguhan perlu SMTP agar terkirim. Tanpa itu, pendaftaran tetap tersimpan di database.
- Font Inter dimuat dari Google Fonts, jadi perlu koneksi internet.
- **Alamat IP di belakang proxy.** Pembatasan kirim memakai `REMOTE_ADDR`. Jika situs berada di belakang proxy atau CDN (misalnya Cloudflare), semua pengunjung bisa terlihat memakai satu IP sehingga hanya satu orang yang bisa mendaftar tiap 20 detik. Tema menyediakan filter `fresh_client_ip` sebagai titik ekstensi, tetapi tidak mengisinya. Contoh untuk Cloudflare (tambahkan di `functions.php` atau plugin kecil, dan hanya jika situs memang di belakang Cloudflare):

  ```php
  add_filter( 'fresh_client_ip', function ( $ip ) {
      return isset( $_SERVER['HTTP_CF_CONNECTING_IP'] )
          ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) )
          : $ip;
  } );
  ```
- **Nonce dan cache halaman.** Nonce dibuat saat halaman dirender. Jika halaman form di-cache oleh plugin cache, nonce bisa kedaluwarsa dan pengiriman ditolak dengan pesan "Sesi formulir sudah kedaluwarsa". Kecualikan `/pendaftaran/` dan halaman detail pelatihan dari cache.
- **Pembatasan kirim tidak atomik.** Pembatasan memakai transient (cek lalu set), sehingga dua request yang benar-benar bersamaan masih mungkin lolos. Ini cukup untuk mengurangi spam sederhana, bukan perlindungan penuh. Untuk lalu lintas tinggi, gunakan CAPTCHA atau pembatasan di level server.

## Penggunaan AI

Saya memakai Claude (chat) selama pengerjaan, sesuai aturan tes. Rincian lengkap per branch ada di [`AI-LOG.md`](AI-LOG.md). Ringkasannya:

**Dibantu AI**
- Usulan struktur tema, kerangka `functions.php`, dan design tokens.
- Draf kode: header, footer, helper ikon, post type dan taxonomy, query filter dan pagination, form 3 langkah (handler AJAX, validasi, JS), halaman detail (meta box, parser, template, form sidebar), pembuat data demo, dan CSS.
- Rancangan langkah 2 dan 3 pada form pendaftaran, serta format penyimpanan konten detail.
- Tinjauan kode `inc/registration.php` dan `assets/js/main.js` menjelang pengiriman.

**Saya kerjakan dan perbaiki sendiri**
- Membuat repo, branch, dan pull request, serta memasang Local dan situs WordPress.
- Mengambil warna dan aset dari desain (logo, lencana, gambar), memilih foto hero, dan menyesuaikan nama berkas gambar.
- Membaca ketiga desain dan menyimpulkan alur antar halaman.
- Menguji setiap fitur di browser (desktop dan mobile), lalu menemukan dan memperbaiki masalah: header tertutup admin bar, tampilan lencana ISO, `function.php` yang seharusnya `functions.php`, file template section yang belum dibuat, dan `main.js` yang berhenti di halaman tanpa form filter.
- Menilai setiap saran hasil tinjauan kode sebelum menerapkannya. Sebagian saya terapkan, sebagian saya tolak dengan alasan yang dicatat di `AI-LOG.md`.
- Menemukan sendiri dan memperbaiki deklarasi ganda `fresh_on_activation()` serta blok `wp_mail` yang tidak pernah dieksekusi.
- Mengatur menu dan data di WP Admin, serta memeriksa data pendaftaran yang masuk.

Kode dari AI saya baca, jalankan, dan uji sebelum di-commit. Riwayat commit dan `AI-LOG.md` mencatat perkembangannya per branch.

## Lisensi aset

Logo dan materi merek milik PT Fresh Galang Mandiri. Tema ini dibuat khusus untuk keperluan tes.