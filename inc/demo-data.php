<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function fresh_seed_pelatihan() {
    fresh_ensure_jenis_terms();

    $kategori = array( 'K3 & Safety', 'Konstruksi', 'Manajemen', 'Lingkungan' );
    $lokasi   = array( 'Yogyakarta', 'Jakarta', 'Bandung', 'Surabaya' );
    $metode   = array( 'Online', 'Online', 'Offline', 'Hybrid' );

    $sets = array(
        'sertifikasi'     => array(
            'Pelatihan Ahli K3 Umum',
            'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi',
            'Pelatihan Ahli K3 Konstruksi',
            'Pelatihan Ahli K3 Listrik',
            'Pelatihan Ahli K3 Kimia',
            'Pelatihan Ahli K3 Pesawat Angkat dan Angkut',
            'Pelatihan Petugas Pertolongan Pertama pada Kecelakaan',
            'Pelatihan Auditor SMK3',
            'Pelatihan Teknisi Perancah',
            'Pelatihan Operator Forklift',
            'Pelatihan Ahli K3 Lingkungan Kerja',
            'Pelatihan Petugas Penanggulangan Kebakaran',
        ),
        'non-sertifikasi' => array(
            'Workshop Budaya Keselamatan Kerja',
            'Pelatihan Manajemen Risiko Dasar',
            'Pelatihan Investigasi Insiden',
            'Pelatihan Komunikasi Efektif di Tempat Kerja',
            'Pelatihan Manajemen Proyek Dasar',
            'Pelatihan Kepemimpinan untuk Supervisor',
            'Pelatihan Penyusunan SOP',
            'Pelatihan Tanggap Darurat',
            'Workshop HIRADC',
            'Pelatihan Ergonomi Perkantoran',
            'Pelatihan Penerapan 5R',
            'Pelatihan Manajemen Waktu',
        ),
    );

    $created = 0;
    $day     = 7;

    foreach ( $sets as $jenis => $titles ) {
        for ( $i = 0; $i < 30; $i++ ) {
            $post_id = wp_insert_post( array(
                'post_type'    => 'pelatihan',
                'post_status'  => 'publish',
                'post_title'   => $titles[ $i % count( $titles ) ],
                'post_content' => 'Deskripsi pelatihan contoh. Ganti dengan materi, tujuan, dan persyaratan peserta.',
            ), true );

            if ( is_wp_error( $post_id ) ) {
                continue;
            }

            update_post_meta( $post_id, '_tanggal_pelatihan', gmdate( 'Y-m-d', strtotime( '+' . $day . ' days' ) ) );
            $day += 2;

            wp_set_object_terms( $post_id, $jenis, 'jenis_pelatihan' );
            wp_set_object_terms( $post_id, $kategori[ $i % 4 ], 'kategori_pelatihan' );
            wp_set_object_terms( $post_id, $metode[ ( $i + 1 ) % 4 ], 'metode_pelatihan' );
            wp_set_object_terms( $post_id, $lokasi[ ( $i + 2 ) % 4 ], 'lokasi_pelatihan' );
            $created++;
        }
    }

    return $created;
}

function fresh_demo_menu() {
    add_management_page( 'Demo Pelatihan', 'Demo Pelatihan', 'manage_options', 'fresh-demo-pelatihan', 'fresh_demo_page' );
}
add_action( 'admin_menu', 'fresh_demo_menu' );

function fresh_demo_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $existing = wp_count_posts( 'pelatihan' );
    $total    = isset( $existing->publish ) ? (int) $existing->publish : 0;

    echo '<div class="wrap"><h1>Demo Pelatihan</h1>';

    if ( isset( $_POST['fresh_seed'] ) && check_admin_referer( 'fresh_seed_action' ) ) {
        if ( $total > 0 ) {
            echo '<div class="notice notice-warning"><p>Data pelatihan sudah ada, pembuatan data demo dibatalkan.</p></div>';
        } else {
            $count = fresh_seed_pelatihan();
            echo '<div class="notice notice-success"><p>' . esc_html( $count ) . ' data pelatihan berhasil dibuat.</p></div>';
            $total = $count;
        }
    }

    echo '<p>Membuat 60 data contoh (30 Sertifikasi dan 30 Non Sertifikasi). Hanya berjalan jika belum ada data pelatihan.</p>';
    echo '<p>Jumlah pelatihan saat ini: <strong>' . esc_html( $total ) . '</strong></p>';
    echo '<form method="post">';
    wp_nonce_field( 'fresh_seed_action' );
    echo '<input type="hidden" name="fresh_seed" value="1">';
    submit_button( 'Buat data demo' );
    echo '</form></div>';
}