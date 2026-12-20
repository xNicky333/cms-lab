<?php
/**
 * Plugin Name: SkyTech SMTP (Codespaces)
 */
defined('ABSPATH') || exit;

add_action('phpmailer_init', function ($mailer) {
    $host = getenv('SKY_SMTP_HOST');
    if ($host !== 'mailpit') {
        return;
    }
    $mailer->isSMTP();
    $mailer->Host = $host;
    $mailer->Port = (int) (getenv('SKY_SMTP_PORT') ?: 1025);
    $mailer->SMTPAuth = false;
    $mailer->SMTPAutoTLS = false;
});
