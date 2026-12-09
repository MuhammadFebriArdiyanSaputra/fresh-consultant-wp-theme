<?php
get_header();

$f = fresh_get_filters();
?>

<section class="page-hero" style="background-image:url('<?php echo esc_url( fresh_img( 'hero-pelatihan.png' ) ); ?>')">
    <div class="container">
        <p class="page-hero__eyebrow">Program Pelatihan</p>
        <h1 class="page-hero__title">Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
    </div>
</section>

<section class="training-filter">
    <div class="container">
        <form class="filter-form" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">
            <div class="filter-search">
                <div class="filter-search__field">
                    <span class="filter-search__icon"><?php echo fresh_icon( 'search', 20 ); ?></span>
                    <input type="search" name="q" placeholder="Cari pelatihan atau kompetensi..." value="<?php echo esc_attr( $f['q'] ); ?>">
                </div>
                <button class="btn btn-primary" type="submit">Cari Pelatihan</button>
            </div>

            <div class="filter-row">
                <?php
                fresh_filter_select( 'kategori', 'Kategori', fresh_term_options( 'kategori_pelatihan' ), $f['kategori'] );
                fresh_filter_select( 'metode', 'Metode', fresh_term_options( 'metode_pelatihan' ), $f['metode'] );
                fresh_filter_select( 'jenis', 'Sertifikasi', array(
                    'sertifikasi'     => 'Sertifikasi',
                    'non-sertifikasi' => 'Non Sertifikasi',
                ), $f['jenis'] );
                fresh_filter_select( 'lokasi', 'Lokasi', fresh_term_options( 'lokasi_pelatihan' ), $f['lokasi'] );
                fresh_filter_select( 'urut', 'Urutkan', array(
                    'terdekat' => 'Tanggal terdekat',
                    'terjauh'  => 'Tanggal terjauh',
                    'judul'    => 'Judul A-Z',
                ), $f['urut'] );
                ?>
            </div>
        </form>
    </div>
</section>

<?php
if ( '' === $f['jenis'] || 'sertifikasi' === $f['jenis'] ) {
    get_template_part( 'template-parts/training-section', null, array(
        'title' => 'Sertifikasi',
        'jenis' => 'sertifikasi',
        'param' => 'hal_sertifikasi',
        'id'    => 'sertifikasi',
        'class' => '',
    ) );
}

if ( '' === $f['jenis'] || 'non-sertifikasi' === $f['jenis'] ) {
    get_template_part( 'template-parts/training-section', null, array(
        'title' => 'Non Sertifikasi',
        'jenis' => 'non-sertifikasi',
        'param' => 'hal_non',
        'id'    => 'non-sertifikasi',
        'class' => 'training-section--alt',
    ) );
}

get_footer();