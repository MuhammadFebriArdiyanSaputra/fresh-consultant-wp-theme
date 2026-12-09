<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Post type that stores submissions (admin only).
 */
function fresh_register_pendaftaran() {
    register_post_type( 'pendaftaran', array(
        'labels'       => array(
            'name'          => 'Pendaftaran',
            'singular_name' => 'Pendaftaran',
            'all_items'     => 'Semua Pendaftaran',
            'edit_item'     => 'Detail Pendaftaran',
            'not_found'     => 'Belum ada pendaftaran',
        ),
        'public'       => false,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-clipboard',
        'menu_position' => 6,
        'supports'     => array( 'title', 'editor' ),
        'map_meta_cap' => true,
        'capabilities' => array( 'create_posts' => 'do_not_allow' ),
    ) );
}
add_action( 'init', 'fresh_register_pendaftaran' );

function fresh_pendaftaran_labels() {
    return array(
        'judul'      => 'Judul pelatihan',
        'jumlah'     => 'Jumlah peserta',
        'perusahaan' => 'Nama perusahaan',
        'pic'        => 'Nama PIC',
        'jabatan'    => 'Jabatan',
        'email'      => 'Email',
        'telepon'    => 'Telepon',
        'metode'     => 'Metode',
        'tanggal'    => 'Perkiraan tanggal',
    );
}

/**
 * Admin list columns and a read-only detail box.
 */
function fresh_pendaftaran_columns( $columns ) {
    return array(
        'cb'           => $columns['cb'],
        'title'        => 'Pendaftaran',
        'fresh_pic'    => 'PIC',
        'fresh_kontak' => 'Kontak',
        'fresh_jumlah' => 'Peserta',
        'date'         => $columns['date'],
    );
}
add_filter( 'manage_pendaftaran_posts_columns', 'fresh_pendaftaran_columns' );

function fresh_pendaftaran_column_content( $column, $post_id ) {
    if ( 'fresh_pic' === $column ) {
        echo esc_html( get_post_meta( $post_id, '_reg_pic', true ) );
    } elseif ( 'fresh_kontak' === $column ) {
        echo esc_html( get_post_meta( $post_id, '_reg_email', true ) ) . '<br>' . esc_html( get_post_meta( $post_id, '_reg_telepon', true ) );
    } elseif ( 'fresh_jumlah' === $column ) {
        $jumlah = get_post_meta( $post_id, '_reg_jumlah', true );
        echo esc_html( '' !== $jumlah ? $jumlah : '-' );
    }
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fresh_pendaftaran_column_content', 10, 2 );

function fresh_pendaftaran_add_metabox() {
    add_meta_box( 'fresh_pendaftaran_detail', 'Data Pendaftar', 'fresh_pendaftaran_metabox', 'pendaftaran', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fresh_pendaftaran_add_metabox' );

function fresh_pendaftaran_metabox( $post ) {
    echo '<table class="widefat striped"><tbody>';
    foreach ( fresh_pendaftaran_labels() as $key => $label ) {
        $value = get_post_meta( $post->ID, '_reg_' . $key, true );
        printf( '<tr><th style="width:200px">%s</th><td>%s</td></tr>', esc_html( $label ), '' !== $value ? esc_html( $value ) : '-' );
    }
    echo '</tbody></table><p class="description">Catatan pendaftar ada di kolom isi (editor) di atas.</p>';
}

/**
 * Form field output (text-like inputs).
 */
function fresh_form_field( $args ) {
    $a = wp_parse_args( $args, array(
        'name'         => '',
        'label'        => '',
        'type'         => 'text',
        'placeholder'  => '',
        'required'     => false,
        'rules'        => '',
        'message'      => '',
        'value'        => '',
        'class'        => '',
        'autocomplete' => 'off',
        'inputmode'    => '',
        'maxlength'    => '',
    ) );

    $id = 'field-' . $a['name'];

    printf( '<div class="form-field %s">', esc_attr( $a['class'] ) );
    printf(
        '<label for="%s">%s%s</label>',
        esc_attr( $id ),
        esc_html( $a['label'] ),
        $a['required'] ? ' <span class="req" aria-hidden="true">*</span>' : ''
    );
    printf(
        '<input type="%1$s" id="%2$s" name="%3$s" placeholder="%4$s" value="%5$s" autocomplete="%6$s"%7$s%8$s%9$s data-rules="%10$s" data-message="%11$s" aria-describedby="%2$s-error">',
        esc_attr( $a['type'] ),
        esc_attr( $id ),
        esc_attr( $a['name'] ),
        esc_attr( $a['placeholder'] ),
        esc_attr( $a['value'] ),
        esc_attr( $a['autocomplete'] ),
        $a['required'] ? ' aria-required="true"' : '',
        $a['inputmode'] ? ' inputmode="' . esc_attr( $a['inputmode'] ) . '"' : '',
        $a['maxlength'] ? ' maxlength="' . (int) $a['maxlength'] . '"' : '',
        esc_attr( $a['rules'] ),
        esc_attr( $a['message'] )
    );
    printf( '<p class="field-error" id="%s-error" role="alert"></p>', esc_attr( $id ) );
    echo '</div>';
}

/**
 * AJAX handler.
 */
function fresh_handle_registration() {
    $nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
    if ( ! wp_verify_nonce( $nonce, 'fresh_registration' ) ) {
        wp_send_json_error( array( 'message' => 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.' ), 403 );
    }

    // Honeypot: real users never fill this hidden field. Pretend success to bots.
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( array( 'message' => 'Pendaftaran berhasil dikirim.' ) );
    }

    // Simple throttle: one submission per IP every 20 seconds.
    $ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    $ip = apply_filters( 'fresh_client_ip', $ip );
    $throttle = 'fresh_reg_' . md5( $ip );
    if ( get_transient( $throttle ) ) {
        wp_send_json_error( array( 'message' => 'Terlalu banyak percobaan. Coba lagi dalam beberapa detik.' ), 429 );
    }

    $text = function ( $key ) {
        return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
    };

    $data = array(
        'judul'      => $text( 'judul' ),
        'jumlah'     => $text( 'jumlah' ),
        'perusahaan' => $text( 'perusahaan' ),
        'pic'        => $text( 'pic' ),
        'jabatan'    => $text( 'jabatan' ),
        'email'      => sanitize_email( $text( 'email' ) ),
        'telepon'    => preg_replace( '/[^0-9+]/', '', $text( 'telepon' ) ),
        'metode'     => $text( 'metode' ),
        'tanggal'    => $text( 'tanggal' ),
        'catatan'    => isset( $_POST['catatan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['catatan'] ) ) : '',
        'setuju'     => ! empty( $_POST['setuju'] ),
    );

    $errors = array();

    if ( '' === $data['perusahaan'] ) {
        $errors['perusahaan'] = 'Nama perusahaan wajib diisi.';
    } elseif ( mb_strlen( $data['perusahaan'], 'UTF-8' ) > 150 ) {
        $errors['perusahaan'] = 'Nama perusahaan terlalu panjang.';
    }
    if ( mb_strlen( $data['judul'], 'UTF-8' ) > 200 ) {
        $errors['judul'] = 'Judul pelatihan terlalu panjang.';
    }
    if ( '' !== $data['jumlah'] && ! preg_match( '/^[1-9][0-9]{0,4}$/', $data['jumlah'] ) ) {
        $errors['jumlah'] = 'Masukkan jumlah peserta berupa angka lebih dari 0.';
    }
    if ( '' === $data['pic'] ) {
        $errors['pic'] = 'Nama penanggung jawab wajib diisi.';
    }
    if ( ! is_email( $data['email'] ) ) {
        $errors['email'] = 'Format email tidak valid.';
    }
    if ( ! preg_match( '/^\+?[0-9]{8,15}$/', $data['telepon'] ) ) {
        $errors['telepon'] = 'Nomor telepon harus 8 sampai 15 digit.';
    }
    if ( ! in_array( $data['metode'], array( '', 'Online', 'Offline', 'Hybrid' ), true ) ) {
        $errors['metode'] = 'Pilihan metode tidak valid.';
    }
    if ( '' !== $data['tanggal'] ) {
        if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $data['tanggal'], $m ) || ! checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) {
            $errors['tanggal'] = 'Format tanggal tidak valid.';
        } elseif ( $data['tanggal'] < wp_date( 'Y-m-d' ) ) {
            $errors['tanggal'] = 'Tanggal tidak boleh sebelum hari ini.';
        }
    }
    if ( mb_strlen( $data['catatan'], 'UTF-8' ) > 1000 ) {
        $errors['catatan'] = 'Catatan maksimal 1000 karakter.';
    }
    if ( ! $data['setuju'] ) {
        $errors['setuju'] = 'Anda perlu menyetujui sebelum mengirim.';
    }

    if ( $errors ) {
        wp_send_json_error( array( 'message' => 'Periksa kembali data Anda.', 'errors' => $errors ), 422 );
    }

    $title   = $data['perusahaan'] . ( '' !== $data['judul'] ? ' - ' . $data['judul'] : '' );
    $post_id = wp_insert_post( wp_slash( array(
        'post_type'    => 'pendaftaran',
        'post_status'  => 'publish',
        'post_title'   => $title,
        'post_content' => $data['catatan'],
    ) ), true );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( array( 'message' => 'Data gagal disimpan. Silakan coba lagi.' ), 500 );
    }

    foreach ( array_keys( fresh_pendaftaran_labels() ) as $key ) {
        update_post_meta( $post_id, '_reg_' . $key, wp_slash( $data[ $key ] ) );
    }

    // Email notification. A mail failure must not fail the registration, the data is already saved.
    $lines = array( 'Pendaftaran pelatihan baru diterima.', '' );
    foreach ( fresh_pendaftaran_labels() as $key => $label ) {
        $lines[] = $label . ': ' . ( '' !== $data[ $key ] ? $data[ $key ] : '-' );
    }
    $lines[] = 'Catatan: ' . ( '' !== $data['catatan'] ? $data['catatan'] : '-' );

    $sent = wp_mail(
        get_option( 'admin_email' ),
        'Pendaftaran pelatihan baru: ' . $data['perusahaan'],
        implode( "\n", $lines ),
        array( 'Reply-To: ' . $data['email'] )
    );
    if ( ! $sent ) {
        error_log( 'Fresh Consultant: notification email failed for registration #' . $post_id );
    }

    set_transient( $throttle, 1, 20 );

    wp_send_json_success( array( 'message' => 'Pendaftaran berhasil dikirim.' ) );
}

function fresh_ensure_pendaftaran_page() {
    if ( get_page_by_path( 'pendaftaran' ) ) {
        return;
    }
    wp_insert_post( array(
        'post_type'   => 'page',
        'post_status' => 'publish',
        'post_title'  => 'Pendaftaran',
        'post_name'   => 'pendaftaran',
    ) );
}

add_action( 'wp_ajax_nopriv_fresh_submit_registration', 'fresh_handle_registration' );
add_action( 'wp_ajax_fresh_submit_registration', 'fresh_handle_registration' );