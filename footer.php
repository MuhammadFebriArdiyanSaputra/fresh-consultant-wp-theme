</main>

<?php $company = fresh_company(); ?>
<footer class="site-footer">
    <div class="container">

        <div class="footer-top">
            <div class="footer-brand">
                <img class="footer-logo" src="<?php echo esc_url( fresh_img( 'logo-light.png' ) ); ?>" alt="Fresh Consultant" height="64">
                <h2 class="footer-company"><?php echo esc_html( $company['name'] ); ?></h2>
                <p class="footer-address"><?php echo esc_html( $company['address'] ); ?></p>

                <div class="footer-badges">
                    <div>
                        <span class="footer-label">Terdaftar di</span>
                        <img class="badge-alpk3" src="<?php echo esc_url( fresh_img( 'alpk3.jpg' ) ); ?>" alt="ALPK3 Indonesia" height="48">
                    </div>
                    <div>
                        <span class="footer-label">Tersertifikasi</span>
                        <div class="badge-iso">
                            <img src="<?php echo esc_url( fresh_img( 'iso-9001.png' ) ); ?>" alt="ISO 9001:2015" width="48" height="48">
                            <img src="<?php echo esc_url( fresh_img( 'iso-45001.png' ) ); ?>" alt="ISO 45001:2018" width="48" height="48">
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-nav">
                <h3 class="footer-heading">Navigasi</h3>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'depth'          => 1,
                    'fallback_cb'    => 'fresh_nav_fallback',
                ) );
                ?>
            </div>

            <div class="footer-help">
                <h3 class="footer-heading">Butuh bantuan?</h3>
                <ul class="footer-contact">
                    <li>
                        <span class="contact-icon"><?php echo fresh_icon( 'phone', 20 ); ?></span>
                        <span><strong>Kontak</strong><br><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $company['phone'] ) ); ?>"><?php echo esc_html( $company['phone'] ); ?></a></span>
                    </li>
                    <li>
                        <span class="contact-icon"><?php echo fresh_icon( 'mail', 20 ); ?></span>
                        <span><strong>Email</strong><br><a href="mailto:<?php echo esc_attr( $company['email'] ); ?>"><?php echo esc_html( $company['email'] ); ?></a></span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Copyright <?php echo esc_html( gmdate( 'Y' ) ); ?>. <?php echo esc_html( $company['name'] ); ?></p>
            <ul class="footer-social">
                <?php foreach ( $company['social'] as $network => $url ) : ?>
                    <li>
                        <a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>" target="_blank" rel="noopener">
                            <?php echo fresh_icon( $network, 18 ); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>