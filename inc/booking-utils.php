<?php
add_action('wp_ajax_submit_booking', 'kf_submit_booking');
add_action('wp_ajax_nopriv_submit_booking', 'kf_submit_booking');

function kf_submit_booking() {
    $date = sanitize_text_field($_POST['date']);
    $time = sanitize_text_field($_POST['time']);
    $people = intval($_POST['people']);
    $name = sanitize_text_field($_POST['name']);
    $phone = sanitize_text_field($_POST['phone']);
    $email = sanitize_email($_POST['email']);
    $address = sanitize_text_field($_POST['address']);
    $promocode = sanitize_text_field($_POST['promocode']);

    if (!$date || !$time || !$name || !$phone) {
        wp_send_json_error('Пожалуйста, заполните все обязательные поля.');
    }

    // Проверка: уже есть бронь на это время?
    $existing = new WP_Query([
        'post_type' => 'booking',
        'posts_per_page' => -1,
        'meta_query' => [
            [
                'key' => 'booking_date',
                'value' => $date,
                'compare' => '='
            ],
            [
                'key' => 'booking_time',
                'value' => $time,
                'compare' => '='
            ]
        ]
    ]);

    if ($existing->have_posts()) {
        wp_send_json_error('На выбранную дату и время уже есть бронирование.');
    }

    // Создание брони
    $post_id = wp_insert_post([
        'post_type' => 'booking',
        'post_title' => "Бронирование $name — $date $time",
        'post_status' => 'publish',
    ]);

    if (is_wp_error($post_id)) {
        wp_send_json_error('Ошибка при создании брони.');
    }

    // Сохраняем кастомные метаполя
    $date_parts = explode('/', $date);
    $date_db = "{$date_parts[2]}-{$date_parts[1]}-{$date_parts[0]}";
    update_post_meta($post_id, 'booking_date', $date_db);
    update_post_meta($post_id, 'booking_time', $time);
    update_post_meta($post_id, 'booking_people', $people);
    update_post_meta($post_id, 'booking_name', $name);
    update_post_meta($post_id, 'booking_phone', $phone);
    update_post_meta($post_id, 'booking_email', $email);
    update_post_meta($post_id, 'booking_address', $address);
    update_post_meta($post_id, 'booking_promocode', $promocode);

    wp_send_json_success();
}





add_action('wp_ajax_get_unavailable_times', 'get_unavailable_times');
add_action('wp_ajax_nopriv_get_unavailable_times', 'get_unavailable_times');

function get_unavailable_times() {
    $date = sanitize_text_field($_POST['date']); // "dd/mm/yyyy"

    // Пример: преобразуем в Y-m-d для базы
    $parts = explode('/', $date);
    $formatted = "{$parts[2]}-{$parts[1]}-{$parts[0]}";

    // Здесь ты выбираешь из базы занятые часы, например:
    // $unavailable = ['12:00', '14:00', '16:00'];
    $unavailable = get_booked_hours_for_date($formatted); // твоя логика тут

    wp_send_json_success($unavailable);
}

function get_booked_hours_for_date($date) {
    global $wpdb;

    // Здесь предполагается, что дата хранится в метаполе 'booking_date' в формате 'Y-m-d',
    // а время — в метаполе 'booking_time' (например, '12:00')
    $results = $wpdb->get_col($wpdb->prepare("
        SELECT meta_value 
        FROM {$wpdb->prefix}postmeta 
        WHERE meta_key = 'booking_time' 
        AND post_id IN (
            SELECT post_id FROM {$wpdb->prefix}postmeta 
            WHERE meta_key = 'booking_date' AND meta_value = %s
        )
    ", $date));

    return $results ?: []; // Возвращаем пустой массив, если ничего не найдено
}

function add_booking_meta_boxes() {
    // Meta box for booking date
    add_meta_box(
        'booking_date',
        'Дата бронирования',
        'display_booking_date_meta_box',
        'booking', // Post type
        'normal',
        'high'
    );

    // Meta box for booking time
    add_meta_box(
        'booking_time',
        'Время бронирования',
        'display_booking_time_meta_box',
        'booking', // Post type
        'normal',
        'high'
    );

    // Meta box for number of people
    add_meta_box(
        'booking_people',
        'Кол-во людей',
        'display_booking_people_meta_box',
        'booking', // Post type
        'normal',
        'high'
    );

    // Meta box for booking name
    add_meta_box(
        'booking_name',
        'Имя бронирующего',
        'display_booking_name_meta_box',
        'booking', // Post type
        'normal',
        'high'
    );

    // Meta box for phone
    add_meta_box(
        'booking_phone',
        'Телефон',
        'display_booking_phone_meta_box',
        'booking', // Post type
        'normal',
        'high'
    );

    // Meta box for email
    add_meta_box(
        'booking_email',
        'E-Mail',
        'display_booking_email_meta_box',
        'booking', // Post type
        'normal',
        'high'
    );

    // Meta box for address
    add_meta_box(
        'booking_address',
        'Адрес',
        'display_booking_address_meta_box',
        'booking', // Post type
        'normal',
        'high'
    );

    // Meta box for promocode
    add_meta_box(
        'booking_promocode',
        'Промокод',
        'display_booking_promocode_meta_box',
        'booking', // Post type
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_booking_meta_boxes');

function display_booking_date_meta_box($post) {
    $booking_date = get_post_meta($post->ID, 'booking_date', true);
    echo '<input type="text" name="booking_date" value="' . esc_attr($booking_date) . '" class="widefat" />';
}

function display_booking_time_meta_box($post) {
    $booking_time = get_post_meta($post->ID, 'booking_time', true);
    echo '<input type="text" name="booking_time" value="' . esc_attr($booking_time) . '" class="widefat" />';
}

function display_booking_people_meta_box($post) {
    $booking_people = get_post_meta($post->ID, 'booking_people', true);
    echo '<input type="number" name="booking_people" value="' . esc_attr($booking_people) . '" class="widefat" />';
}

function display_booking_name_meta_box($post) {
    $booking_name = get_post_meta($post->ID, 'booking_name', true);
    echo '<input type="text" name="booking_name" value="' . esc_attr($booking_name) . '" class="widefat" />';
}

function display_booking_phone_meta_box($post) {
    $booking_phone = get_post_meta($post->ID, 'booking_phone', true);
    echo '<input type="text" name="booking_phone" value="' . esc_attr($booking_phone) . '" class="widefat" />';
}

function display_booking_email_meta_box($post) {
    $booking_email = get_post_meta($post->ID, 'booking_email', true);
    echo '<input type="email" name="booking_email" value="' . esc_attr($booking_email) . '" class="widefat" />';
}

function display_booking_address_meta_box($post) {
    $booking_address = get_post_meta($post->ID, 'booking_address', true);
    echo '<input type="text" name="booking_address" value="' . esc_attr($booking_address) . '" class="widefat" />';
}

function display_booking_promocode_meta_box($post) {
    $booking_promocode = get_post_meta($post->ID, 'booking_promocode', true);
    echo '<input type="text" name="booking_promocode" value="' . esc_attr($booking_promocode) . '" class="widefat" />';
}

// Save the meta box data when the post is saved
function save_booking_meta($post_id) {
    if (isset($_POST['booking_date'])) {
        update_post_meta($post_id, 'booking_date', sanitize_text_field($_POST['booking_date']));
    }

    if (isset($_POST['booking_time'])) {
        update_post_meta($post_id, 'booking_time', sanitize_text_field($_POST['booking_time']));
    }

    if (isset($_POST['booking_people'])) {
        update_post_meta($post_id, 'booking_people', intval($_POST['booking_people']));
    }

    if (isset($_POST['booking_name'])) {
        update_post_meta($post_id, 'booking_name', sanitize_text_field($_POST['booking_name']));
    }

    if (isset($_POST['booking_phone'])) {
        update_post_meta($post_id, 'booking_phone', sanitize_text_field($_POST['booking_phone']));
    }

    if (isset($_POST['booking_email'])) {
        update_post_meta($post_id, 'booking_email', sanitize_email($_POST['booking_email']));
    }

    if (isset($_POST['booking_address'])) {
        update_post_meta($post_id, 'booking_address', sanitize_text_field($_POST['booking_address']));
    }

    if (isset($_POST['booking_promocode'])) {
        update_post_meta($post_id, 'booking_promocode', sanitize_text_field($_POST['booking_promocode']));
    }
}
add_action('save_post', 'save_booking_meta');

