<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function fresh_register_pelatihan() {
    register_post_type( 'pelatihan', array(
        'labels'        => array(
            'name'          => 'Pelatihan',
            'singular_name' => 'Pelatihan',
            'add_new_item'  => 'Tambah Pelatihan',
            'edit_item'     => 'Edit Pelatihan',
            'all_items'     => 'Semua Pelatihan',
            'search_items'  => 'Cari Pelatihan',
            'not_found'     => 'Pelatihan tidak ditemukan',
        ),
        'public'        => true,
        'has_archive'   => 'pelatihan',
        'rewrite'       => array( 'slug' => 'pelatihan' ),
        'menu_icon'     => 'dashicons-welcome-learn-more',
        'menu_position' => 5,
        'show_in_rest'  => true,
        'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
    ) );

    $taxonomies = array(
        'kategori_pelatihan' => 'Kategori',
        'metode_pelatihan'   => 'Metode',
        'jenis_pelatihan'    => 'Jenis',
        'lokasi_pelatihan'   => 'Lokasi',
    );

    foreach ( $taxonomies as $slug => $label ) {
        register_taxonomy( $slug, 'pelatihan', array(
            'label'             => $label,
            'hierarchical'      => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => false,
            'query_var'         => false,
        ) );
    }
}
add_action( 'init', 'fresh_register_pelatihan' );

/**
 * Make sure the two "jenis" terms exist.
 */
function fresh_ensure_jenis_terms() {
    $terms = array(
        'sertifikasi'     => 'Sertifikasi',
        'non-sertifikasi' => 'Non Sertifikasi',
    );
    foreach ( $terms as $slug => $name ) {
        if ( ! term_exists( $slug, 'jenis_pelatihan' ) ) {
            wp_insert_term( $name, 'jenis_pelatihan', array( 'slug' => $slug ) );
        }
    }
}

/**
 * On theme activation: register, create terms, refresh permalinks.
 */
function fresh_on_activation() {
    fresh_register_pelatihan();
    fresh_ensure_jenis_terms();
    fresh_ensure_pendaftaran_page();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fresh_on_activation' );

/**
 * Meta box: training date.
 */
function fresh_add_pelatihan_metabox() {
    add_meta_box( 'fresh_pelatihan_detail', 'Detail Pelatihan', 'fresh_pelatihan_metabox', 'pelatihan', 'side' );
}
add_action( 'add_meta_boxes', 'fresh_add_pelatihan_metabox' );

function fresh_pelatihan_metabox( $post ) {
    wp_nonce_field( 'fresh_pelatihan_meta', 'fresh_pelatihan_nonce' );
    $tanggal = get_post_meta( $post->ID, '_tanggal_pelatihan', true );
    ?>
    <p>
        <label for="fresh_tanggal"><strong>Tanggal pelaksanaan</strong></label><br>
        <input type="date" id="fresh_tanggal" name="fresh_tanggal" value="<?php echo esc_attr( $tanggal ); ?>" style="width:100%">
    </p>
    <?php
}

function fresh_save_pelatihan_meta( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! isset( $_POST['fresh_pelatihan_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_pelatihan_nonce'] ) ), 'fresh_pelatihan_meta' ) ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $tanggal = isset( $_POST['fresh_tanggal'] ) ? sanitize_text_field( wp_unslash( $_POST['fresh_tanggal'] ) ) : '';
    if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $tanggal ) ) {
        update_post_meta( $post_id, '_tanggal_pelatihan', $tanggal );
    } else {
        delete_post_meta( $post_id, '_tanggal_pelatihan' );
    }
}
add_action( 'save_post_pelatihan', 'fresh_save_pelatihan_meta' );

/**
 * The archive builds its own queries, so keep the main one light.
 */
function fresh_archive_main_query( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'pelatihan' ) ) {
        $query->set( 'posts_per_page', 1 );
        $query->set( 'no_found_rows', true );
    }
}
add_action( 'pre_get_posts', 'fresh_archive_main_query' );