<?php
if (!defined('ABSPATH')) exit;

/*
 * Центральное хранилище бронирований
 * Без WooCommerce
 * Без дублирования писем
 */

function zorb_get_bookings() {
    return get_option('zorb_bookings', []);
}

function zorb_save_booking($data) {
    $bookings = zorb_get_bookings();
    $bookings[] = $data;
    update_option('zorb_bookings', $bookings);
}

function zorb_send_booking_email($booking, $status = 'success') {

    $lang = $booking['lang'] ?? 'en';

    $subjects = [
        'en' => 'Order '.$booking['order_id'],
        'ru' => 'Заказ '.$booking['order_id'],
        'lv' => 'Pasūtījums '.$booking['order_id'],
    ];

    $subject = $subjects[$lang]
        .' — '.$booking['activity']
        .' — '.$booking['date'].' '.$booking['time']
        .' — '.$booking['players'].' players';

    ob_start();
    include get_template_directory() . '/email-templates/'.$status.'-'.$lang.'.php';
    $message = ob_get_clean();

    $headers = ['Content-Type: text/html; charset=UTF-8'];

    // PDF
    if (file_exists(get_template_directory().'/inc/pdf-generator.php')) {
        require_once get_template_directory().'/inc/pdf-generator.php';
        $pdf_url = zorb_generate_invoice_pdf($booking);
        $message .= '<p><a href="'.$pdf_url.'">Download PDF</a></p>';
    }

    // клиент
    wp_mail($booking['email'], $subject, $message, $headers);

    // админ
    wp_mail(get_option('admin_email'), $subject, $message, $headers);
}

/*
 * Хук — квиз вызывает ЭТОТ метод
 * Старую отправку писем в квизе отключить
 */
function zorb_handle_quiz_booking($booking) {

    // защита от дублей
    if (empty($booking['order_id'])) {
        $booking['order_id'] = 'ZORB-'.time().'-'.rand(100,999);
    }

    zorb_save_booking($booking);

    zorb_send_booking_email($booking, 'success');
}
