<?php
get_header();

while ( have_posts() ) :
    the_post();

    $post_id      = get_the_ID();
    $raw_title    = get_post_field( 'post_title', $post_id );
    $d            = fresh_training_detail( $post_id );
    $register_url = home_url( '/pendaftaran/' ) . '?judul=' . rawurlencode( $raw_title );

    $tabs = array( 'overview' => 'Overview' );
    if ( $d['modul'] ) {
        $tabs['kurikulum'] = 'Kurikulum';
    }
    if ( $d['persyaratan'] ) {
        $tabs['persyaratan'] = 'Persyaratan';
    }
    if ( $d['fasilitas'] ) {
        $tabs['fasilitas'] = 'Fasilitas';
    }
    if ( $d['method'] ) {
        $tabs['training-method'] = 'Training Method';
    }
    if ( $d['jadwal'] ) {
        $tabs['jadwal'] = 'Jadwal';
    }
    ?>

    <section class="detail-hero">
        <div class="container detail-hero__inner">
            <div class="detail-hero__text">
                <h1 class="detail-hero__title"><?php the_title(); ?></h1>

                <?php if ( $d['sertifikat'] ) : ?>
                    <p class="detail-badge">
                        <?php echo fresh_icon( 'check-circle', 20 ); ?>
                        <span><?php echo esc_html( $d['sertifikat'] ); ?></span>
                    </p>
                <?php endif; ?>

                <a class="btn btn-primary" href="<?php echo esc_url( $register_url ); ?>">Daftar Pelatihan Sekarang</a>
            </div>

            <div class="detail-hero__media">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'large' ); ?>
                <?php else : ?>
                    <img src="<?php echo esc_url( fresh_img( 'hero-pelatihan.png' ) ); ?>" alt="">
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php if ( $d['tanggal'] || $d['metode'] || $d['lokasi'] ) : ?>
        <section class="detail-info">
            <div class="container">
                <ul class="detail-info__list">
                    <?php if ( $d['tanggal'] ) : ?>
                        <li><?php echo fresh_icon( 'calendar', 24 ); ?><span><?php echo esc_html( $d['tanggal'] ); ?></span></li>
                    <?php endif; ?>
                    <?php if ( $d['metode'] ) : ?>
                        <li><?php echo fresh_icon( $d['metode_icon'], 24 ); ?><span><?php echo esc_html( $d['metode'] ); ?></span></li>
                    <?php endif; ?>
                    <?php if ( $d['lokasi'] ) : ?>
                        <li><?php echo fresh_icon( 'map-pin', 24 ); ?><span><?php echo esc_html( $d['lokasi'] ); ?></span></li>
                    <?php endif; ?>
                </ul>
            </div>
        </section>
    <?php endif; ?>

    <nav class="detail-tabs" aria-label="Bagian halaman">
        <div class="container">
            <ul>
                <?php foreach ( $tabs as $id => $label ) : ?>
                    <li><a href="#<?php echo esc_attr( $id ); ?>"<?php echo ( 'overview' === $id ) ? ' class="is-active" aria-current="true"' : ''; ?>><?php echo esc_html( $label ); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>

    <div class="container detail-layout">
        <div class="detail-main">

            <section class="detail-section" id="overview">
                <h2>Tentang Pelatihan</h2>
                <div class="prose"><?php the_content(); ?></div>
            </section>

            <?php if ( $d['modul'] ) : ?>
                <section class="detail-section" id="kurikulum">
                    <h2>Modul yang Dipelajari</h2>
                    <div class="accordion">
                        <?php foreach ( $d['modul'] as $group ) : ?>
                            <details class="accordion__item" open>
                                <summary class="accordion__summary">
                                    <span><?php echo esc_html( $group['title'] ); ?></span>
                                    <?php echo fresh_icon( 'chevron', 20 ); ?>
                                </summary>
                                <?php fresh_check_list( $group['items'] ); ?>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if ( $d['persyaratan'] ) : ?>
                <section class="detail-section" id="persyaratan">
                    <h2>Persyaratan Peserta</h2>
                    <div class="list-card"><?php fresh_check_list( $d['persyaratan'] ); ?></div>
                </section>
            <?php endif; ?>

            <?php if ( $d['fasilitas'] ) : ?>
                <section class="detail-section" id="fasilitas">
                    <h2>Fasilitas</h2>
                    <div class="list-card"><?php fresh_check_list( $d['fasilitas'] ); ?></div>
                </section>
            <?php endif; ?>

            <?php if ( $d['method'] ) : ?>
                <section class="detail-section" id="training-method">
                    <h2>Training Method</h2>
                    <div class="list-card"><?php fresh_check_list( $d['method'] ); ?></div>
                </section>
            <?php endif; ?>

            <?php if ( $d['jadwal'] ) : ?>
                <section class="detail-section" id="jadwal">
                    <h2>Jadwal Pelatihan Tersedia</h2>
                    <div class="table-wrap">
                        <table class="schedule">
                            <thead>
                                <tr><th>Tanggal</th><th>Tempat</th><th>Kota</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ( $d['jadwal'] as $row ) : ?>
                                    <tr>
                                        <td><strong><?php echo esc_html( $row['tanggal'] ); ?></strong></td>
                                        <td><?php echo esc_html( $row['tempat'] ); ?></td>
                                        <td><?php echo esc_html( $row['kota'] ); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>

        </div>

        <aside class="detail-aside" id="daftar">
            <div class="enroll-card">
                <form class="detail-form" id="enroll-form" novalidate>
                    <input type="hidden" name="pelatihan_id" value="<?php echo (int) $post_id; ?>">

                    <div class="hp-field" aria-hidden="true">
                        <label for="field-website">Website</label>
                        <input type="text" id="field-website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <?php
                    fresh_form_field( array(
                        'name'         => 'nama',
                        'label'        => 'Nama Lengkap',
                        'placeholder'  => 'Masukkan nama lengkap Anda',
                        'required'     => true,
                        'rules'        => 'required',
                        'message'      => 'Nama lengkap wajib diisi.',
                        'autocomplete' => 'name',
                    ) );
                    fresh_form_field( array(
                        'name'        => 'perusahaan',
                        'label'       => 'Nama Perusahaan',
                        'placeholder' => 'Masukkan nama perusahaan',
                        'required'    => true,
                        'rules'       => 'required',
                        'message'     => 'Nama perusahaan wajib diisi.',
                    ) );
                    fresh_form_field( array(
                        'name'         => 'email',
                        'label'        => 'Email',
                        'type'         => 'email',
                        'placeholder'  => 'Masukkan email Anda',
                        'required'     => true,
                        'rules'        => 'required|email',
                        'message'      => 'Email wajib diisi.',
                        'autocomplete' => 'email',
                    ) );
                    fresh_form_field( array(
                        'name'         => 'telepon',
                        'label'        => 'No Hp',
                        'type'         => 'tel',
                        'placeholder'  => 'Masukkan nomor HP Anda',
                        'required'     => true,
                        'rules'        => 'required|phone',
                        'message'      => 'Nomor HP wajib diisi.',
                        'autocomplete' => 'tel',
                    ) );
                    ?>

                    <div class="form-field">
                        <label for="field-judul">Judul Pelatihan <span class="req" aria-hidden="true">*</span></label>
                        <input type="text" id="field-judul" name="judul" value="<?php echo esc_attr( $raw_title ); ?>" readonly>
                    </div>

                    <div class="form-field">
                        <label for="field-pesan">Pesan <span class="req" aria-hidden="true">*</span></label>
                        <textarea id="field-pesan" name="pesan" rows="3" maxlength="1000" placeholder="Tulis pesan Anda" data-rules="required" data-message="Pesan wajib diisi." aria-describedby="field-pesan-error"></textarea>
                        <p class="field-error" id="field-pesan-error" role="alert"></p>
                    </div>

                    <button type="submit" class="btn btn-primary" id="enroll-submit"><span>Daftar Pelatihan Sekarang</span></button>
                </form>

                <div class="enroll-success" id="enroll-success" hidden>
                    <span class="register-success__icon"><?php echo fresh_icon( 'check', 32 ); ?></span>
                    <h3>Pendaftaran terkirim</h3>
                    <p>Terima kasih. Tim kami akan segera menghubungi Anda.</p>
                </div>
            </div>
        </aside>
    </div>

    <?php
    $related_ids = fresh_related_trainings( $post_id, 3 );
    if ( $related_ids ) :
        $related = new WP_Query( array(
            'post_type'      => 'pelatihan',
            'post__in'       => $related_ids,
            'orderby'        => 'post__in',
            'posts_per_page' => 3,
            'no_found_rows'  => true,
        ) );
        ?>
        <section class="related-section">
            <div class="container">
                <h2 class="section-title">Pelatihan yang Mungkin Anda Butuhkan</h2>
                <div class="training-grid">
                    <?php
                    while ( $related->have_posts() ) {
                        $related->the_post();
                        get_template_part( 'template-parts/card', 'pelatihan' );
                    }
                    ?>
                </div>
            </div>
        </section>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>

<?php endwhile; ?>

<?php get_footer(); ?>