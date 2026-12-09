<?php
get_header();

$prefill = isset( $_GET['judul'] ) ? sanitize_text_field( wp_unslash( $_GET['judul'] ) ) : '';
$worker  = get_template_directory() . '/assets/images/register-worker.png';
?>

<section class="register-section">
    <div class="container">
        <div class="register-card">

            <aside class="register-aside">
                <h1 class="register-aside__title">Pendaftaran Pelatihan</h1>
                <p class="register-aside__text">Lengkapi data secara bertahap</p>
                <?php if ( file_exists( $worker ) ) : ?>
                    <img class="register-aside__img" src="<?php echo esc_url( fresh_img( 'register-worker.png' ) ); ?>" alt="">
                <?php endif; ?>
            </aside>

            <div class="register-main">
                <div id="register-flow">
                    <h2 class="register-heading">Daftarkan kebutuhan pelatihan Anda</h2>

                    <div class="progress" aria-hidden="true">
                        <span class="progress__bar is-active"></span>
                        <span class="progress__bar"></span>
                        <span class="progress__bar"></span>
                    </div>
                    <div class="progress-meta" aria-live="polite">
                        <span>Langkah <span id="progress-step">1</span> dari 3</span>
                        <span id="progress-name">Kebutuhan Pelatihan</span>
                    </div>

                    <noscript><p class="notice">Aktifkan JavaScript untuk mengisi formulir ini.</p></noscript>

                    <form id="register-form" novalidate>
                        <div class="hp-field" aria-hidden="true">
                            <label for="field-website">Website</label>
                            <input type="text" id="field-website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Langkah 1 -->
                        <div class="form-step is-active" data-step="1">
                            <h3 class="form-step__title">Informasi Pelatihan</h3>
                            <div class="form-grid">
                                <?php
                                fresh_form_field( array(
                                    'name'        => 'judul',
                                    'label'       => 'Judul Pelatihan',
                                    'placeholder' => 'Masukkan judul pelatihan',
                                    'value'       => $prefill,
                                    'maxlength'   => 200,
                                ) );
                                fresh_form_field( array(
                                    'name'        => 'jumlah',
                                    'label'       => 'Jumlah Peserta',
                                    'placeholder' => 'Contoh : 10 Peserta',
                                    'inputmode'   => 'numeric',
                                    'rules'       => 'number',
                                ) );
                                fresh_form_field( array(
                                    'name'        => 'perusahaan',
                                    'label'       => 'Nama Perusahaan',
                                    'placeholder' => 'Masukkan nama perusahaan',
                                    'required'    => true,
                                    'rules'       => 'required',
                                    'message'     => 'Nama perusahaan wajib diisi.',
                                    'class'       => 'form-field--full',
                                    'maxlength'   => 150,
                                ) );
                                ?>
                            </div>
                        </div>

                        <!-- Langkah 2 -->
                        <div class="form-step" data-step="2">
                            <h3 class="form-step__title">Data Kontak</h3>
                            <div class="form-grid">
                                <?php
                                fresh_form_field( array(
                                    'name'         => 'pic',
                                    'label'        => 'Nama Penanggung Jawab',
                                    'placeholder'  => 'Masukkan nama lengkap',
                                    'required'     => true,
                                    'rules'        => 'required',
                                    'message'      => 'Nama penanggung jawab wajib diisi.',
                                    'autocomplete' => 'name',
                                ) );
                                fresh_form_field( array(
                                    'name'        => 'jabatan',
                                    'label'       => 'Jabatan',
                                    'placeholder' => 'Contoh : HRD Manager',
                                ) );
                                fresh_form_field( array(
                                    'name'         => 'email',
                                    'label'        => 'Email',
                                    'type'         => 'email',
                                    'placeholder'  => 'nama@perusahaan.com',
                                    'required'     => true,
                                    'rules'        => 'required|email',
                                    'message'      => 'Email wajib diisi.',
                                    'autocomplete' => 'email',
                                ) );
                                fresh_form_field( array(
                                    'name'         => 'telepon',
                                    'label'        => 'Nomor Telepon / WhatsApp',
                                    'type'         => 'tel',
                                    'placeholder'  => 'Contoh : 081234567890',
                                    'required'     => true,
                                    'rules'        => 'required|phone',
                                    'message'      => 'Nomor telepon wajib diisi.',
                                    'autocomplete' => 'tel',
                                ) );
                                ?>
                            </div>
                        </div>

                        <!-- Langkah 3 -->
                        <div class="form-step" data-step="3">
                            <h3 class="form-step__title">Konfirmasi Pendaftaran</h3>
                            <div class="form-grid">
                                <div class="form-field">
                                    <label for="field-metode">Metode yang diinginkan</label>
                                    <select id="field-metode" name="metode" data-rules="" aria-describedby="field-metode-error">
                                        <option value="">Belum ditentukan</option>
                                        <option value="Online">Online</option>
                                        <option value="Offline">Offline</option>
                                        <option value="Hybrid">Hybrid</option>
                                    </select>
                                    <p class="field-error" id="field-metode-error" role="alert"></p>
                                </div>

                                <?php
                                fresh_form_field( array(
                                    'name'  => 'tanggal',
                                    'label' => 'Perkiraan Tanggal Pelaksanaan',
                                    'type'  => 'date',
                                    'rules' => 'future',
                                ) );
                                ?>

                                <div class="form-field form-field--full">
                                    <label for="field-catatan">Catatan (opsional)</label>
                                    <textarea id="field-catatan" name="catatan" rows="3" maxlength="1000" placeholder="Tuliskan kebutuhan atau pertanyaan Anda" data-rules="" aria-describedby="field-catatan-error"></textarea>
                                    <p class="field-error" id="field-catatan-error" role="alert"></p>
                                </div>

                                <div class="form-field form-field--full">
                                    <h4 class="summary-title">Ringkasan</h4>
                                    <dl class="summary" id="summary"></dl>
                                </div>

                                <div class="form-field form-field--full">
                                    <label class="check">
                                        <input type="checkbox" id="field-setuju" name="setuju" value="1" data-rules="required" data-message="Anda perlu menyetujui sebelum mengirim." aria-describedby="field-setuju-error">
                                        <span>Saya menyetujui data ini digunakan untuk keperluan penawaran pelatihan.</span>
                                    </label>
                                    <p class="field-error" id="field-setuju-error" role="alert"></p>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline btn-back" id="btn-back" hidden>Kembali</button>
                            <button type="button" class="btn btn-primary" id="btn-next">
                                <span>Selanjutnya</span>
                                <?php echo fresh_icon( 'chevron', 16 ); ?>
                            </button>
                            <button type="submit" class="btn btn-primary" id="btn-submit" hidden>
                                <span>Kirim Pendaftaran</span>
                            </button>
                        </div>
                    </form>
                </div>

                <div class="register-success" id="register-success" hidden>
                    <span class="register-success__icon"><?php echo fresh_icon( 'check', 36 ); ?></span>
                    <h2>Pendaftaran terkirim</h2>
                    <p>Terima kasih. Tim kami akan menghubungi Anda melalui email atau telepon yang Anda cantumkan.</p>
                    <div class="register-success__actions">
                        <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke Beranda</a>
                        <button type="button" class="btn btn-outline" id="btn-again">Kirim pendaftaran lain</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<div class="toast-stack" id="toast-stack" aria-live="polite"></div>

<?php get_footer(); ?>