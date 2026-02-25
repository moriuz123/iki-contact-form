<?php

if (! defined('ABSPATH')) exit;

class IKI_CF_Handler
{

    public function __construct()
    {
        add_action('init', array($this, 'handle_form'));
    }

    public function handle_form()
    {

        // Cek apakah form disubmit
        if (! isset($_POST['iki_cf_submit'])) {
            return;
        }

        // Verifikasi nonce untuk keamanan
        if (! wp_verify_nonce($_POST['iki_cf_nonce'], 'iki_cf_submit')) {
            wp_die('Security check failed');
        }

        // Sanitasi input — ini penting untuk keamanan!
        $nama   = sanitize_text_field($_POST['iki_nama']);
        $email  = sanitize_email($_POST['iki_email']);
        $subjek = sanitize_text_field($_POST['iki_subjek']);
        $pesan  = sanitize_textarea_field($_POST['iki_pesan']);

        // Validasi field wajib
        if (empty($nama) || empty($email) || empty($pesan)) {
            wp_redirect(add_query_arg('error', '1', wp_get_referer()));
            exit;
        }

        // Validasi format email
        if (! is_email($email)) {
            wp_redirect(add_query_arg('error', '1', wp_get_referer()));
            exit;
        }

        // Kirim email
        $to      = get_option('admin_email');
        $subject = 'Pesan Baru: ' . $subjek;
        $body    = "Nama: {$nama}\n";
        $body   .= "Email: {$email}\n\n";
        $body   .= "Pesan:\n{$pesan}";
        $headers = array(
            'Content-Type: text/plain; charset=UTF-8',
            'Reply-To: ' . $nama . ' <' . $email . '>',
        );

        $sent = wp_mail($to, $subject, $body, $headers);

        // Redirect sesuai hasil
        if ($sent) {
            wp_redirect(add_query_arg('sent', '1', wp_get_referer()));
        } else {
            wp_redirect(add_query_arg('error', '1', wp_get_referer()));
        }
        exit;
    }
}
