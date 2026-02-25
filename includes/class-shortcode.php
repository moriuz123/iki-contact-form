<?php

if (! defined('ABSPATH')) exit;

class IKI_CF_Shortcode
{

    public function __construct()
    {
        add_shortcode('iki_contact_form', array($this, 'render_form'));
    }

    public function render_form($atts)
    {

        // Cek apakah form sudah disubmit
        $success = isset($_GET['sent']) && $_GET['sent'] == '1';
        $error   = isset($_GET['error']) && $_GET['error'] == '1';

        ob_start(); ?>

        <div class="iki-cf-wrapper">

            <?php if ($success) : ?>
                <div class="iki-cf-alert iki-cf-success">
                    ✅ Pesan berhasil dikirim! Kami akan segera menghubungi kamu.
                </div>
            <?php endif; ?>

            <?php if ($error) : ?>
                <div class="iki-cf-alert iki-cf-error">
                    ❌ Terjadi kesalahan. Silakan coba lagi.
                </div>
            <?php endif; ?>

            <form class="iki-contact-form" method="post" action="">
                <?php wp_nonce_field('iki_cf_submit', 'iki_cf_nonce'); ?>

                <div class="iki-form-group">
                    <label for="iki_nama">Nama Lengkap <span>*</span></label>
                    <input type="text" id="iki_nama" name="iki_nama" placeholder="Nama kamu" required>
                </div>

                <div class="iki-form-group">
                    <label for="iki_email">Email <span>*</span></label>
                    <input type="email" id="iki_email" name="iki_email" placeholder="email@kamu.com" required>
                </div>

                <div class="iki-form-group">
                    <label for="iki_subjek">Subjek</label>
                    <input type="text" id="iki_subjek" name="iki_subjek" placeholder="Subjek pesan">
                </div>

                <div class="iki-form-group">
                    <label for="iki_pesan">Pesan <span>*</span></label>
                    <textarea id="iki_pesan" name="iki_pesan" rows="6" placeholder="Tulis pesanmu..." required></textarea>
                </div>

                <button type="submit" name="iki_cf_submit" class="iki-btn-submit">
                    Kirim Pesan →
                </button>
            </form>

        </div>

<?php
        return ob_get_clean();
    }
}
