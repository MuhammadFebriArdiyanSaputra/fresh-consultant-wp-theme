<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Quick enrollment from the training detail page. Saved as a "pendaftaran" entry.
 */
function fresh_handle_enrollment() {
    $nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
    if ( ! wp_verify_nonce( $nonce, 'fresh_enrollment' ) ) {
        wp_send_json_error( array( 'message' => 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.' ), 403 );
    }

    // Honeypot: pretend success to bots.
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( array( 'message' => 'Pendaftaran berhasil dikirim.' ) );
    }

    $ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    $ip = apply_filters( 'fresh_client_ip', $ip );
    $throttle = 'fresh_enr_' . md5( $ip );
    if ( get_transient( $throttle ) ) {
        wp_send_json_error( array( 'message' => 'Terlalu banyak percobaan. Coba lagi dalam beberapa detik.' ), 429 );
    }

    // The training title comes from the database, never from the posted form.
    $training_id = isset( $_POST['pelatihan_id'] ) ? absint( $_POST['pelatihan_id'] ) : 0;
    $training    = $training_id ? get_post( $training_id ) : null;
    if ( ! $training || 'pelatihan' !== $training->post_type || 'publish' !== $training->post_status ) {
        wp_send_json_error( array( 'message' => 'Pelatihan tidak ditemukan.' ), 400 );
    }

    $text = function ( $key ) {
        return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
    };

    $data = array(
        'nama'       => $text( 'nama' ),
        'perusahaan' => $text( 'perusahaan' ),
        'email'      => sanitize_email( $text( 'email' ) ),
        'telepon'    => preg_replace( '/[^0-9+]/', '', $text( 'telepon' ) ),
        'pesan'      => isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '',
    );

    $errors = array();

    if ( '' === $data['nama'] ) {
        $errors['nama'] = 'Nama lengkap wajib diisi.';
    } elseif ( mb_strlen( $data['nama'], 'UTF-8' ) > 100 ) {
        $errors['nama'] = 'Nama terlalu panjang.';
    }
    if ( '' === $data['perusahaan'] ) {
        $errors['perusahaan'] = 'Nama perusahaan wajib diisi.';
    } elseif ( mb_strlen( $data['perusahaan'], 'UTF-8' ) > 150 ) {
        $errors['perusahaan'] = 'Nama perusahaan terlalu panjang.';
    }
    if ( ! is_email( $data['email'] ) ) {
        $errors['email'] = 'Format email tidak valid.';
    }
    if ( ! preg_match( '/^\+?[0-9]{8,15}$/', $data['telepon'] ) ) {
        $errors['telepon'] = 'Nomor HP harus 8 sampai 15 digit.';
    }
    if ( '' === $data['pesan'] ) {
        $errors['pesan'] = 'Pesan wajib diisi.';
    } elseif ( mb_strlen( $data['pesan'], 'UTF-8' ) > 1000 ) {
        $errors['pesan'] = 'Pesan maksimal 1000 karakter.';
    }

    if ( $errors ) {
        wp_send_json_error( array( 'message' => 'Periksa kembali data Anda.', 'errors' => $errors ), 422 );
    }

    $judul   = $training->post_title;
    $post_id = wp_insert_post( wp_slash( array(
        'post_type'    => 'pendaftaran',
        'post_status'  => 'publish',
        'post_title'   => $data['perusahaan'] . ' - ' . $judul,
        'post_content' => $data['pesan'],
    ) ), true );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( array( 'message' => 'Data gagal disimpan. Silakan coba lagi.' ), 500 );
    }

    $meta = array(
        '_reg_judul'        => $judul,
        '_reg_perusahaan'   => $data['perusahaan'],
        '_reg_pic'          => $data['nama'],
        '_reg_email'        => $data['email'],
        '_reg_telepon'      => $data['telepon'],
        '_reg_sumber'       => 'Halaman detail',
        '_reg_pelatihan_id' => (string) $training_id,
    );
    foreach ( $meta as $key => $value ) {
        update_post_meta( $post_id, $key, wp_slash( $value ) );
    }

    // A mail failure must not fail the enrollment, the data is already saved.
    $lines = array(
        'Pendaftaran baru dari halaman detail pelatihan.',
        '',
        'Pelatihan: ' . $judul,
        'Tautan: ' . get_permalink( $training_id ),
        'Nama: ' . $data['nama'],
        'Perusahaan: ' . $data['perusahaan'],
        'Email: ' . $data['email'],
        'Telepon: ' . $data['telepon'],
        'Pesan: ' . $data['pesan'],
    );

    $sent = wp_mail(
        get_option( 'admin_email' ),
        'Pendaftaran pelatihan: ' . $judul,
        implode( "\n", $lines ),
        array( 'Reply-To: ' . $data['email'] )
    );
    if ( ! $sent ) {
        error_log( 'Fresh Consultant: notification email failed for enrollment #' . $post_id );
    }

    set_transient( $throttle, 1, 20 );

    wp_send_json_success( array( 'message' => 'Pendaftaran berhasil dikirim.' ) );
}
add_action( 'wp_ajax_nopriv_fresh_submit_enrollment', 'fresh_handle_enrollment' );
add_action( 'wp_ajax_fresh_submit_enrollment', 'fresh_handle_enrollment' );

/**
 * Admin list: show where each entry came from.
 */
function fresh_pendaftaran_source_column( $columns ) {
    $new = array();
    foreach ( $columns as $key => $label ) {
        if ( 'date' === $key ) {
            $new['fresh_sumber'] = 'Sumber';
        }
        $new[ $key ] = $label;
    }
    return $new;
}
add_filter( 'manage_pendaftaran_posts_columns', 'fresh_pendaftaran_source_column', 20 );

function fresh_pendaftaran_source_content( $column, $post_id ) {
    if ( 'fresh_sumber' === $column ) {
        $source = get_post_meta( $post_id, '_reg_sumber', true );
        echo esc_html( $source ? $source : 'Form pendaftaran' );
    }
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fresh_pendaftaran_source_content', 10, 2 );