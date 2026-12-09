# AI Usage Log

Tools: Claude (chat).

## Branch feat/base-layout
- Dibantu AI: usulan struktur folder tema, kode awal `style.css` header dan `functions.php`, daftar design tokens.
- Saya kerjakan sendiri: membuat repo dan branch, memperbaiki nama file `function.php` menjadi `functions.php`, menyesuaikan Theme URI, memasang Local dan situs WordPress, mengambil warna dari desain.

## Branch feat/header-footer
- Dibantu AI: draf `header.php`, `footer.php`, `inc/helpers.php`, CSS header dan footer, JS menu mobile dan panel cari.
- Saya kerjakan sendiri: crop logo dan lencana dari desain, membuat menu di WP Admin, menguji tampilan desktop dan mobile, memperbaiki header yang tertutup admin bar dan tampilan logo ISO.

## Branch feat/pelatihan-archive
- Dibantu AI: draf Custom Post Type `pelatihan` beserta taxonomy (kategori, metode, jenis, lokasi) dan meta box tanggal, query filter dan pencarian, pagination dua section dengan parameter URL terpisah, pembuat data demo di Tools, `archive-pelatihan.php`, template part kartu dan section, CSS hero, filter, kartu, dan pagination, serta JS dropdown filter otomatis.
- Keputusan desain yang diusulkan AI dan saya terima: memakai parameter `q` untuk pencarian arsip (bukan `?s=` bawaan WordPress, karena akan memakai template pencarian), dan memakai taxonomy untuk filter alih-alih meta.
- Saya kerjakan sendiri: menyimpan ulang permalink, membuat data demo dan memeriksa hasilnya di WP Admin, menyesuaikan nama file gambar hero dan placeholder (`.png`), mengganti foto hero, menguji filter dan pagination di browser.
- Bug yang ditemukan saat pengujian dan diperbaiki: file `template-parts/training-section.php` belum terbuat sehingga section tidak tampil, data demo belum ada sehingga dropdown filter kosong, dan `main.js` berhenti lebih awal di halaman tanpa form filter karena `if (!form) return;` berada di blok yang sama dengan kode menu header (saya pisahkan menjadi dua blok).

## Branch feat/registration-form
- Dibantu AI: draf Custom Post Type `pendaftaran` untuk menyimpan data, handler AJAX dengan nonce, validasi di server, honeypot dan pembatasan kirim per IP, notifikasi email ke admin, template `page-pendaftaran.php`, logika form 3 langkah di `registration.js` (validasi per langkah, ringkasan, notifikasi sukses dan gagal), serta CSS form, progress bar, dan toast.
- Keputusan desain: desain hanya menampilkan langkah 1, jadi isi langkah 2 (data kontak) dan langkah 3 (konfirmasi) dirancang bersama AI. Teks "date" pada desain saya tulis "data" dan "Masukan" menjadi "Masukkan".
- Analisis alur: awalnya AI menafsirkan form 3 langkah sebagai halaman terpisah dari halaman detail pelatihan. Setelah saya membandingkan ketiga desain, alur disimpulkan bersambung: daftar pelatihan, halaman detail, lalu form pendaftaran (judul pelatihan terisi lewat parameter `?judul=`). Ini asumsi dari desain, bukan keterangan resmi dari pemberi tes.
- Saya kerjakan sendiri: membuat halaman "Pendaftaran" di WP Admin, memotong gambar pekerja untuk panel kiri, menguji form di desktop dan mobile, serta mengecek data yang masuk di menu Pendaftaran.
- Bug atau perbaikan yang saya temukan saat pengujian: hasil di browser saya bandingkan dengan desain dan menemukan dua perbedaan.
  - Lencana ISO di footer: desain memakai lingkaran putih kecil dengan logo utuh, sedangkan hasil awal logonya terpotong karena lingkaran tidak punya latar putih dan padding. Saya menerapkan perbaikan CSS dari AI (ukuran, padding, latar putih, dan penyesuaian aturan mobile agar tidak lonjong), lalu mengecek ulang di browser.
  - Foto dan tampilan hero: hero terlihat lebih gelap dan berwarna biru dibanding desain, serta ukuran judul dan tinggi hero berbeda. Saya mengganti foto hero sendiri, sedangkan pengurangan overlay dan penyesuaian ukuran judul diusulkan AI.
    - Gambar pekerja di panel kiri tampil kecil dan bergeser ke kanan karena PNG buatan saya punya area transparan yang lebar. Gambarnya di-trim (dipotong ke tepi orang) dengan bantuan AI.
  - Aturan `.form-actions` hilang saat saya mengedit CSS (kesalahan saat menerapkan instruksi AI yang ambigu), sehingga tombol "Selanjutnya" menempel di bawah input. Aturannya dikembalikan.

## Branch feat/pelatihan-detail
- Dibantu AI: draf `single-pelatihan.php`, meta box konten halaman detail (modul, persyaratan, fasilitas, training method, jadwal, tanggal selesai, info sertifikat), parser teks per baris, format rentang tanggal, pelatihan terkait, pengisi konten contoh di Tools, handler AJAX form pendaftaran cepat di sidebar (`inc/enrollment.php`), `detail.js` (tab aktif mengikuti scroll dan form sidebar), serta CSS halaman detail.
- Keputusan desain: konten detail disimpan sebagai post meta dengan format satu butir per baris (`##` untuk nama kelompok modul, `tanggal | tempat | kota` untuk jadwal) supaya mudah diisi tanpa plugin. Bagian yang datanya kosong disembunyikan bersama tabnya. Judul pelatihan pada form sidebar diambil dari database di sisi server, bukan dari kiriman form.
- Asumsi dari desain: tombol "Daftar Pelatihan Sekarang" di hero membuka halaman pendaftaran dengan judul terisi, sedangkan form di sidebar adalah pendaftaran cepat untuk pelatihan tersebut.
- Saya kerjakan sendiri: menjalankan "Isi konten detail contoh" di Tools dan memeriksa halaman detail di desktop dan mobile, mencoba tab, accordion, dan tabel jadwal, mengedit konten satu pelatihan lewat meta box, serta mengirim form sidebar dan mengecek entri di menu Pendaftaran.
- Bug yang saya temukan saat menguji di mode mobile (DevTools): ikon pencarian pada halaman daftar pelatihan tampil di luar kolom input karena diposisikan terhadap kontainer yang berisi input dan tombol. Saya pisahkan ke pembungkus sendiri (`filter-search__field`) dan menyesuaikan CSS-nya.

## Perbaikan sebelum pengiriman (branch docs/readme)
- Saya meminta tinjauan kode untuk `inc/registration.php` dan `assets/js/main.js`, lalu menilai setiap saran sebelum menerapkannya.
- Diterapkan: `mb_strlen` untuk batas panjang input, pembersihan argumen `printf` yang tidak terpakai, pencatatan kegagalan `wp_mail` tanpa data pribadi, filter `fresh_client_ip` untuk alamat IP di belakang proxy, guard elemen null pada script header, fokus kembali ke tombol setelah Escape, dan penutupan dropdown paksa yang dibatasi untuk perangkat yang bisa hover.
- Tidak diterapkan, dengan alasan: `post_status` private (post type tidak publik, tidak ada di REST, sitemap, atau frontend) dan pemindahan throttle sebelum validasi (get dan set transient tidak atomik, dan akan menghukum pengguna yang salah isi form). Saran "fungsi tak terdefinisi" dan "hook aktivasi tidak terpasang" juga keliru karena keduanya ada di `inc/pelatihan.php`.
- Bug yang saya temukan sendiri: pemeriksaan `git grep` menunjukkan `fresh_on_activation()` terdefinisi dua kali (di `inc/pelatihan.php` dan `inc/registration.php`), yang akan menyebabkan error "Cannot redeclare". Saya menyatukannya di `inc/pelatihan.php` dan memastikan pembuatan halaman Pendaftaran berjalan saat tema diaktifkan ulang. Saat menerapkan pencatatan email, saya juga sempat menaruh blok `wp_mail` setelah `wp_send_json_success()` di `inc/enrollment.php` sehingga tidak pernah dieksekusi. Saya menyadarinya saat meninjau ulang dan memindahkannya ke tempat yang benar.
- Dicatat sebagai keterbatasan di README: alamat IP di belakang proxy dan nonce pada halaman yang di-cache.