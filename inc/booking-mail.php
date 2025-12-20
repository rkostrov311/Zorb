<?php
// ZIP №2 — mail + PDF integration

add_action('zorb_booking_created', function($post_id){
    $lang = get_post_meta($post_id, 'lang', true) ?: 'lv';
    zorb_send_booking_email($post_id, $lang);
});

function zorb_send_booking_email($post_id, $lang = 'lv') {
    $template = __DIR__ . '/email-templates/email-pending-' . $lang . '.php';
    ob_start();
    include $template;
    $html = ob_get_clean();

    wp_mail(
        get_post_meta($post_id, 'email', true),
        'Order ' . get_the_title($post_id),
        $html,
        ['Content-Type: text/html; charset=UTF-8']
    );
}
