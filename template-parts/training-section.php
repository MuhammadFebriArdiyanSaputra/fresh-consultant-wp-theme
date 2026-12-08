<?php
$title = isset( $args['title'] ) ? $args['title'] : '';
$jenis = isset( $args['jenis'] ) ? $args['jenis'] : '';
$param = isset( $args['param'] ) ? $args['param'] : 'hal';
$id    = isset( $args['id'] ) ? $args['id'] : '';
$class = isset( $args['class'] ) ? $args['class'] : '';

$query = fresh_pelatihan_query( $jenis, $param );
?>
<section class="training-section <?php echo esc_attr( $class ); ?>" id="<?php echo esc_attr( $id ); ?>">
    <div class="container">
        <h2 class="section-title"><?php echo esc_html( $title ); ?></h2>

        <?php if ( $query->have_posts() ) : ?>
            <div class="training-grid">
                <?php
                while ( $query->have_posts() ) {
                    $query->the_post();
                    get_template_part( 'template-parts/card', 'pelatihan' );
                }
                ?>
            </div>
            <?php fresh_pagination( $query, $param, $id ); ?>
        <?php else : ?>
            <p class="empty-state">Belum ada pelatihan yang sesuai dengan pencarian Anda.</p>
        <?php endif; ?>
    </div>
</section>
<?php wp_reset_postdata(); ?>