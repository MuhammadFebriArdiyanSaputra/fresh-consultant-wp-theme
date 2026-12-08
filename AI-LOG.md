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