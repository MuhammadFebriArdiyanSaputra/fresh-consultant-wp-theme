<?php
$post_id  = get_the_ID();
$metode   = fresh_first_term( $post_id, 'metode_pelatihan' );
$kategori = fresh_first_term( $post_id, 'kategori_pelatihan' );
$lokasi   = fresh_first_term( $post_id, 'lokasi_pelatihan' );
$tanggal  = fresh_format_date( get_post_meta( $post_id, '_tanggal_pelatihan', true ) );
?>
<article class="training-card">
    <a class="training-card__link" href="<?php the_permalink(); ?>">
        <div class="training-card__media">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
            <?php else : ?>
                <img src="<?php echo esc_url( fresh_img( 'training-placeholder.png' ) ); ?>" alt="" loading="lazy">
            <?php endif; ?>
            <?php if ( $metode ) : ?>
                <span class="training-badge"><?php echo esc_html( $metode ); ?></span>
            <?php endif; ?>
        </div>

        <div class="training-card__body">
            <h3 class="training-card__title"><?php the_title(); ?></h3>

            <?php if ( $kategori || $lokasi ) : ?>
                <p class="training-card__meta">
                    <?php if ( $kategori ) : ?><span><?php echo esc_html( $kategori ); ?></span><?php endif; ?>
                    <?php if ( $kategori && $lokasi ) : ?><span class="sep"></span><?php endif; ?>
                    <?php if ( $lokasi ) : ?><span><?php echo esc_html( $lokasi ); ?></span><?php endif; ?>
                </p>
            <?php endif; ?>

            <?php if ( $tanggal ) : ?>
                <p class="training-card__date">
                    <?php echo fresh_icon( 'calendar', 14 ); ?>
                    <span><?php echo esc_html( $tanggal ); ?></span>
                </p>
            <?php endif; ?>
        </div>
    </a>
</article>