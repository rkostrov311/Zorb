<?php
// booking-utils.php — ZIP №1
// Основано на версии из GitHub (old)

if (!defined('ABSPATH')) exit;

const ZORB_STATUS_PENDING = 'pending';
const ZORB_STATUS_PAID = 'paid';

function zorb_generate_order_id() {
    return 'ZORB-' . date('Ymd-His') . '-' . rand(100,999);
}

function zorb_create_booking($data) {
    $order_id = zorb_generate_order_id();

    $post_id = wp_insert_post([
        'post_type'   => 'zorb_booking',
        'post_status' => 'publish',
        'post_title'  => $order_id,
        'meta_input'  => array_merge($data, [
            'order_id' => $order_id,
            'status'   => ZORB_STATUS_PENDING
        ])
    ]);

    do_action('zorb_booking_created', $post_id);
    return $post_id;
}

function zorb_send_booking_email($post_id, $lang = 'lv') {
    // заглушка — будет в ZIP №2
}
