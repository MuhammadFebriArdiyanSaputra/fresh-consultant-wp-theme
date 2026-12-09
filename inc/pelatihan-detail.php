<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* Meta box: konten halaman detail */

function fresh_detail_fields() {
    return array(
        '_sertifikat_info' => array(
            'label' => 'Info sertifikat',
            'type'  => 'text',
            'hint'  => 'Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi). Kosongkan jika tidak ada.',
        ),
        '_tanggal_selesai' => array(
            'label' => 'Tanggal selesai',
            'type'  => 'date',
            'hint'  => 'Opsional. Kosongkan untuk pelatihan satu hari.',
        ),
        '_modul'           => array(
            'label' => 'Modul yang dipelajari',
            'type'  => 'textarea',
            'hint'  => 'Awali nama kelompok dengan ## lalu tulis satu materi per baris.',
        ),
        '_persyaratan'     => array(
            'label' => 'Persyaratan peserta',
            'type'  => 'textarea',
            'hint'  => 'Satu butir per baris.',
        ),
        '_fasilitas'       => array(
            'label' => 'Fasilitas',
            'type'  => 'textarea',
            'hint'  => 'Satu butir per baris.',
        ),
        '_training_method' => array(
            'label' => 'Training method',
            'type'  => 'textarea',
            'hint'  => 'Satu butir per baris.',
        ),
        '_jadwal'          => array(
            'label' => 'Jadwal tersedia',
            'type'  => 'textarea',
            'hint'  => 'Satu jadwal per baris dengan format: tanggal | tempat | kota',
        ),
    );
}

function fresh_detail_add_metabox() {
    add_meta_box( 'fresh_pelatihan_content', 'Konten Halaman Detail', 'fresh_detail_metabox', 'pelatihan', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'fresh_detail_add_metabox' );

function fresh_detail_metabox( $post ) {
    wp_nonce_field( 'fresh_detail_meta', 'fresh_detail_nonce' );

    foreach ( fresh_detail_fields() as $key => $field ) {
        $value = get_post_meta( $post->ID, $key, true );
        $id    = 'fd' . $key;

        echo '<p><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label><br>';

        if ( 'textarea' === $field['type'] ) {
            printf( '<textarea id="%s" name="fd[%s]" rows="5" style="width:100%%">%s</textarea>', esc_attr( $id ), esc_attr( $key ), esc_textarea( $value ) );
        } else {
            printf( '<input type="%s" id="%s" name="fd[%s]" value="%s" style="width:100%%">', esc_attr( $field['type'] ), esc_attr( $id ), esc_attr( $key ), esc_attr( $value ) );
        }

        echo '<br><span class="description">' . esc_html( $field['hint'] ) . '</span></p>';
    }
}

function fresh_detail_save( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! isset( $_POST['fresh_detail_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_detail_nonce'] ) ), 'fresh_detail_meta' ) ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $input = ( isset( $_POST['fd'] ) && is_array( $_POST['fd'] ) ) ? wp_unslash( $_POST['fd'] ) : array();

    foreach ( fresh_detail_fields() as $key => $field ) {
        $raw = ( isset( $input[ $key ] ) && is_string( $input[ $key ] ) ) ? $input[ $key ] : '';

        if ( 'textarea' === $field['type'] ) {
            $value = sanitize_textarea_field( $raw );
        } elseif ( 'date' === $field['type'] ) {
            $value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
        } else {
            $value = sanitize_text_field( $raw );
        }

        if ( '' === $value ) {
            delete_post_meta( $post_id, $key );
        } else {
            update_post_meta( $post_id, $key, wp_slash( $value ) );
        }
    }
}
add_action( 'save_post_pelatihan', 'fresh_detail_save' );

/* Parser dan helper tampilan */

function fresh_lines( $text ) {
    $lines = preg_split( '/\r\n|\r|\n/', (string) $text );
    $lines = array_map( 'trim', $lines );
    return array_values( array_filter( $lines, 'strlen' ) );
}

function fresh_parse_modul( $text ) {
    $groups  = array();
    $current = null;

    foreach ( fresh_lines( $text ) as $line ) {
        if ( 0 === strpos( $line, '##' ) ) {
            $groups[] = array( 'title' => trim( ltrim( $line, '#' ) ), 'items' => array() );
            $current  = count( $groups ) - 1;
        } else {
            if ( null === $current ) {
                $groups[] = array( 'title' => 'Materi', 'items' => array() );
                $current  = 0;
            }
            $groups[ $current ]['items'][] = $line;
        }
    }

    return $groups;
}

function fresh_parse_jadwal( $text ) {
    $rows = array();
    foreach ( fresh_lines( $text ) as $line ) {
        $cols   = array_map( 'trim', explode( '|', $line ) );
        $rows[] = array(
            'tanggal' => $cols[0],
            'tempat'  => ( isset( $cols[1] ) && '' !== $cols[1] ) ? $cols[1] : '-',
            'kota'    => ( isset( $cols[2] ) && '' !== $cols[2] ) ? $cols[2] : '-',
        );
    }
    return $rows;
}

function fresh_month_names() {
    return array( '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' );
}

/**
 * "2 - 4 September 2026", "28 Agustus - 2 September 2026", or a single date.
 */
function fresh_format_date_range( $start, $end ) {
    if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', (string) $start, $s ) ) {
        return '';
    }
    if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', (string) $end, $e ) || $end <= $start ) {
        return fresh_format_date( $start );
    }

    $bulan = fresh_month_names();

    if ( $s[1] === $e[1] && $s[2] === $e[2] ) {
        return (int) $s[3] . ' - ' . (int) $e[3] . ' ' . $bulan[ (int) $s[2] ] . ' ' . $s[1];
    }
    if ( $s[1] === $e[1] ) {
        return (int) $s[3] . ' ' . $bulan[ (int) $s[2] ] . ' - ' . (int) $e[3] . ' ' . $bulan[ (int) $e[2] ] . ' ' . $s[1];
    }
    return fresh_format_date( $start ) . ' - ' . fresh_format_date( $end );
}

/**
 * Everything the detail template needs, in one array.
 */
function fresh_training_detail( $post_id ) {
    $meta = function ( $key ) use ( $post_id ) {
        return get_post_meta( $post_id, $key, true );
    };

    $metode = fresh_first_term( $post_id, 'metode_pelatihan' );

    return array(
        'tanggal'     => fresh_format_date_range( $meta( '_tanggal_pelatihan' ), $meta( '_tanggal_selesai' ) ),
        'metode'      => ( 'Offline' === $metode ) ? 'Tatap Muka (Offline)' : $metode,
        'metode_icon' => ( 'Offline' === $metode ) ? 'book-open' : 'monitor',
        'lokasi'      => fresh_first_term( $post_id, 'lokasi_pelatihan' ),
        'sertifikat'  => $meta( '_sertifikat_info' ),
        'modul'       => fresh_parse_modul( $meta( '_modul' ) ),
        'persyaratan' => fresh_lines( $meta( '_persyaratan' ) ),
        'fasilitas'   => fresh_lines( $meta( '_fasilitas' ) ),
        'method'      => fresh_lines( $meta( '_training_method' ) ),
        'jadwal'      => fresh_parse_jadwal( $meta( '_jadwal' ) ),
    );
}

function fresh_check_list( $items ) {
    echo '<ul class="check-list">';
    foreach ( $items as $item ) {
        echo '<li>' . fresh_icon( 'check-circle', 20 ) . '<span>' . esc_html( $item ) . '</span></li>';
    }
    echo '</ul>';
}

/**
 * Up to $limit other trainings: same category first, then the rest.
 */
function fresh_related_trainings( $post_id, $limit = 3 ) {
    $ids   = array();
    $terms = wp_get_post_terms( $post_id, 'kategori_pelatihan', array( 'fields' => 'ids' ) );

    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
        $ids = get_posts( array(
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'post__not_in'   => array( $post_id ),
            'posts_per_page' => $limit,
            'fields'         => 'ids',
            'no_found_rows'  => true,
            'tax_query'      => array( array( 'taxonomy' => 'kategori_pelatihan', 'field' => 'term_id', 'terms' => $terms ) ),
            'meta_key'       => '_tanggal_pelatihan',
            'orderby'        => 'meta_value',
            'order'          => 'ASC',
        ) );
    }

    if ( count( $ids ) < $limit ) {
        $more = get_posts( array(
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'post__not_in'   => array_merge( array( $post_id ), $ids ),
            'posts_per_page' => $limit - count( $ids ),
            'fields'         => 'ids',
            'no_found_rows'  => true,
            'meta_key'       => '_tanggal_pelatihan',
            'orderby'        => 'meta_value',
            'order'          => 'ASC',
        ) );
        $ids = array_merge( $ids, $more );
    }

    return $ids;
}

/**
 * Fill sample detail content for trainings that have none (used from Tools > Demo Pelatihan).
 */
function fresh_seed_detail_content() {
    $ids = get_posts( array(
        'post_type'   => 'pelatihan',
        'post_status' => 'publish',
        'numberposts' => -1,
        'fields'      => 'ids',
    ) );

    $about = "Pelatihan ini dirancang untuk membekali peserta dengan pengetahuan dan keterampilan praktis dalam mengelola keselamatan dan kesehatan kerja di lingkungan kerja. Materi disusun berdasarkan peraturan perundang-undangan yang berlaku dan praktik terbaik di industri.\n\nPeserta akan mempelajari identifikasi bahaya, penilaian risiko, dan langkah pengendalian melalui pemaparan materi, studi kasus, dan latihan. Setelah mengikuti pelatihan, peserta diharapkan mampu menerapkan prosedur kerja aman dan ikut membangun budaya keselamatan di perusahaan.";

    $modul = "## Kelompok Dasar\nPeraturan Perundang-Undangan K3 (2 JP)\nIdentifikasi Bahaya dan Penilaian Risiko (2 JP)\nPrinsip Pengendalian Risiko (1 JP)\nAlat Pelindung Diri dan Penggunaannya (2 JP)\n## Kelompok Penunjang\nUpaya Penyelamatan dalam Keadaan Darurat (2 JP)\nEvaluasi dan Pembahasan Kasus (1 JP)";

    $count = 0;

    foreach ( $ids as $id ) {
        if ( '' !== (string) get_post_meta( $id, '_modul', true ) ) {
            continue;
        }

        $start = get_post_meta( $id, '_tanggal_pelatihan', true );
        $end   = $start ? gmdate( 'Y-m-d', strtotime( $start . ' +2 days' ) ) : '';
        $later = $start ? gmdate( 'Y-m-d', strtotime( $start . ' +35 days' ) ) : '';
        $kota  = fresh_first_term( $id, 'lokasi_pelatihan' );

        $jadwal = array();
        if ( $start ) {
            $jadwal[] = fresh_format_date_range( $start, $end ) . ' | - | ' . $kota;
            $jadwal[] = fresh_format_date_range( $later, gmdate( 'Y-m-d', strtotime( $later . ' +2 days' ) ) ) . ' | - | ' . $kota;
        }

        $values = array(
            '_tanggal_selesai' => $end,
            '_sertifikat_info' => has_term( 'sertifikasi', 'jenis_pelatihan', $id ) ? 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)' : '',
            '_modul'           => $modul,
            '_persyaratan'     => "Berpendidikan minimal SMA atau sederajat\nBerbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan",
            '_fasilitas'       => "Training Kit\nHandout\nSertifikat\n1x Makan Siang dan 2x Coffee Break\nSouvenir",
            '_training_method' => "Pre Test\nPresentasi\nDiscussion\nCase Study\nPost Test\nEvaluation",
            '_jadwal'          => implode( "\n", $jadwal ),
        );

        foreach ( $values as $key => $value ) {
            if ( '' !== $value ) {
                update_post_meta( $id, $key, wp_slash( $value ) );
            }
        }

        $post = get_post( $id );
        if ( $post && 0 === strpos( $post->post_content, 'Deskripsi pelatihan contoh' ) ) {
            wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $about ) ) );
        }

        $count++;
    }

    return $count;
}