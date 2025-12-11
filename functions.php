<?php
//add_filter('show_admin_bar', '__return_false');
add_action('init', function () {
    require get_template_directory() . '/inc/assets.php';
});
require get_template_directory() . '/inc/polylang-strings.php';
require get_template_directory() . '/inc/post-types-inc.php';

add_theme_support('title-tag');
add_action('after_setup_theme', 'theme_register_nav_menu');
function theme_register_nav_menu() {
    register_nav_menus(array(
        'main_menu' => __('Главное меню', 'zorb'),
    ));
}

define('THEME_PATH', get_template_directory_uri());

// Глобальные контакты
if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title'  => 'Global Settings',
        'menu_title'  => 'Global',
        'menu_slug'   => 'global-settings',
        'capability'  => 'edit_posts',
        'redirect'    => false
    ));
}

add_theme_support('post-thumbnails', array('rent'));

// Отключение Gutenberg
if ('disable_gutenberg') {
    remove_theme_support('core-block-patterns');
    add_filter('use_block_editor_for_post_type', '__return_false', 100);
    remove_action('wp_enqueue_scripts', 'wp_common_block_scripts_and_styles');

    add_action('admin_init', function () {
        remove_action('admin_notices', ['WP_Privacy_Policy_Content', 'notice']);
        add_action('edit_form_after_title', ['WP_Privacy_Policy_Content', 'notice']);
    });
}

add_filter('use_block_editor_for_post_type', '__return_false', 10);
add_filter( 'wpcf7_autop_or_not', '__return_false' );
add_filter('acf/settings/save_json', '__return_false');

function enqueue_admin_scripts($hook) {
    if ('edit-tags.php' === $hook || 'term.php' === $hook) {
        wp_enqueue_media();
        wp_enqueue_script('admin-category-image', get_template_directory_uri() . '/admin-category.js', ['jquery'], null, true);
    }
}
add_action('admin_enqueue_scripts', 'enqueue_admin_scripts');

function check_promo_code() {
    if (!isset($_POST['promocode'])) {
        wp_send_json_error('Промокод не указан');
    }

    $promo_code = sanitize_text_field($_POST['promocode']);
    $query = new WP_Query(array(
        'post_type' => 'promo_code',
        'title' => $promo_code,
        'posts_per_page' => 1
    ));

    if ($query->have_posts()) {
        $query->the_post();
        $promo_id = get_the_ID();
        $discount = get_post_meta($promo_id, 'promo_code_discount', true);
        $used = get_post_meta($promo_id, 'promo_code_used', true);

        if ($used) {
            wp_send_json_error('Этот промокод уже использован');
        }

        update_post_meta($promo_id, 'promo_code_used', 1);
        wp_send_json_success(array('discount' => $discount));
    } else {
        wp_send_json_error('Неверный промокод');
    }
}
add_action('wp_ajax_check_promo_code', 'check_promo_code');
add_action('wp_ajax_nopriv_check_promo_code', 'check_promo_code');

require get_template_directory() . '/inc/booking-utils.php';
require_once get_template_directory() . '/inc/config.php';

// Регистрируем AJAX-эндпоинт
add_action('wp_ajax_mypos_create_payment', 'handle_mypos_payment_simple');
add_action('wp_ajax_nopriv_mypos_create_payment', 'handle_mypos_payment_simple');

function handle_mypos_payment_simple() {
    $config = new ConfigLoader();

    $store_id      = $config->getSid();
    $wallet_number = $config->getCn();
    $private_key   = $config->getPrivateKey();
    $key_index     = $config->getIdx();

    $amount  = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $name    = sanitize_text_field($_POST['name']);
    $email   = sanitize_email($_POST['email']);
    $phone   = sanitize_text_field($_POST['phone']);
    $address = isset($_POST['address']) ? sanitize_text_field($_POST['address']) : '';

    if (!$amount || !$email || !$name) {
        wp_send_json_error('Пожалуйста, заполните все обязательные поля.');
    }

    $currency = 'EUR';
    $order_id = uniqid();
    $amount_formatted = number_format($amount, 2, '.', '');

    $fields = array(
        "IPCmethod" => "IPCPurchase",
        "IPCVersion" => "1.4",
        "IPCLanguage" => "en",
        "SID" => $store_id,
        "WalletNumber" => $wallet_number,
        "KeyIndex" => "1",
        "Source" => "",
        "Currency" => "EUR",
        "Amount" => $amount_formatted,
        "OrderID" => $order_id,
        'URL_OK' => home_url('/thank-you'),
        'URL_Cancel' => home_url('/booking-cancelled'),
        'URL_Notify' => home_url('/payment-notify'),
        "Note" => "",
        "ApplicationID" => "",
        "PartnerID" => "",
        "customeremail" => $email,
        "customerphone" => $phone,
        "customerfirstnames" => "",
        "customerfamilyname" => "",
        "customercountry" => "",
        "customercity" => "",
        "customerzipcode" => "",
        "customeraddress" => $address,
        "CartItems" => "1",
        "Article_1" => "ЗОРБ ФУТБОЛ",
        "Quantity_1" => "1",
        "Price_1" => $amount_formatted,
        "Amount_1" => $amount_formatted,
        "Currency_1" => "EUR",
        "CardTokenRequest" => "0",
        "PaymentParametersRequired" => "3",
        "PaymentMethod" => "3"
    );

    $concatenated = base64_encode(implode('-', $fields));
    $privateKeyId = openssl_get_privatekey($private_key);
    
    if (!$privateKeyId) {
        wp_send_json_error('Ошибка загрузки приватного ключа');
    }

    $signature = '';
    openssl_sign($concatenated, $signature, $privateKeyId, OPENSSL_ALGO_SHA256);
    openssl_free_key($privateKeyId);

    $fields['Signature'] = base64_encode($signature);

    wp_send_json_success([
        'payment_url'    => 'https://www.mypos.com/vmp/checkout',
        'payment_fields' => $fields,
    ]);
}

add_shortcode('company_info', function ($atts) {
    $yr = get_field('yr', 'option');
    $atts = shortcode_atts([
        'field' => '',
    ], $atts);

    $fields = [
        'nazvanie_kompanii' => $yr['nazvanie_kompanii'] ?? '',
        'registraczionnyj_nomer' => $yr['registraczionnyj_nomer'] ?? '',
        'adres' => $yr['adres'] ?? '',
        'nazvanie_banka' => $yr['nazvanie_banka'] ?? '',
        'biksvift_kod' => $yr['biksvift_kod'] ?? '',
        'iban' => $yr['iban'] ?? '',
    ];

    ob_start();

    if (!empty($atts['field'])) {
        $field = $atts['field'];
        if (!empty($fields[$field])) {
            echo esc_html($fields[$field]);
        }
    } else {
        ?>
        <div class="company-info">
            <?php if ($fields['nazvanie_kompanii'] && $fields['registraczionnyj_nomer']): ?>
                <p><strong><?= esc_html($fields['nazvanie_kompanii']); ?></strong>, <?= esc_html($fields['registraczionnyj_nomer']); ?></p>
            <?php endif; ?>

            <?php if ($fields['adres']): ?>
                <p><?= esc_html($fields['adres']); ?></p>
            <?php endif; ?>

            <?php if ($fields['nazvanie_banka']): ?>
                <p><strong><?= esc_html($fields['nazvanie_banka']); ?></strong></p>
            <?php endif; ?>

            <?php if ($fields['biksvift_kod']): ?>
                <p><?= esc_html($fields['biksvift_kod']); ?></p>
            <?php endif; ?>

            <?php if ($fields['iban']): ?>
                <p> <?= esc_html($fields['iban']); ?></p>
            <?php endif; ?>
        </div>
        <?php
    }

    return ob_get_clean();
});

add_shortcode('site_url', function () {
    return esc_url(home_url('/'));
});

// ФИКС: Правильная регистрация шорткода квиза
add_shortcode('quiz_form', 'display_quiz_shortcode');
function display_quiz_shortcode($atts = []) {
    // Подключаем файл quiz.php
    ob_start();
    $template_path = get_template_directory() . '/quiz.php';
    
    if (file_exists($template_path)) {
        include $template_path;
    } else {
        echo '<div class="quiz-error">Файл квиза не найден</div>';
    }
    
    return ob_get_clean();
}

// Подключаем скрипты и стили для квиза
function quiz_scripts() {
    // Подключаем стили для Owl Carousel
    wp_enqueue_style('owl-carousel', get_template_directory_uri() . '/css/owl.carousel.min.css');
    
    // Подключаем скрипты
    wp_enqueue_script('jquery');
    wp_enqueue_script('owl-carousel-script', get_template_directory_uri() . '/js/owl.carousel.min.js', array('jquery'), null, true);
    
    // Подключаем скрипты для работы с датой
    wp_enqueue_script('jquery-ui-datepicker');
    wp_enqueue_style('jquery-ui', 'https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css');
    
    // Добавляем кастомные скрипты для квиза
    wp_enqueue_script('quiz-script', get_template_directory_uri() . '/js/quiz.js', array('jquery'), null, true);
    
    // Локализация для AJAX
    wp_localize_script('quiz-script', 'quiz_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('quiz_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'quiz_scripts');


add_action('muplugins_loaded', function () {
    if (!session_id()) {
        session_start();
        register_shutdown_function('session_write_close');
    }
});

add_action('wp_ajax_save_order_data', 'save_order_data');
add_action('wp_ajax_nopriv_save_order_data', 'save_order_data');

function save_order_data() {
    $order = [
        'date'     => sanitize_text_field($_POST['date'] ?? ''),
        'time'     => sanitize_text_field($_POST['time'] ?? ''),
        'people'   => intval($_POST['people'] ?? 0),
        'phone'    => sanitize_text_field($_POST['phone'] ?? ''),
        'email'    => sanitize_email($_POST['email'] ?? ''),
        'address'  => sanitize_text_field($_POST['address'] ?? ''),
        'promocode'=> sanitize_text_field($_POST['promocode'] ?? ''),
        'amount'   => floatval($_POST['amount'] ?? 0),
        'name'     => sanitize_text_field($_POST['name'] ?? ''),
        'venue'    => sanitize_text_field($_POST['venue'] ?? ''),
        'extras'   => isset($_POST['extras']) ? (array) $_POST['extras'] : [],
        'language' => pll_current_language(),
        'order_id' => 'ZORB-' . date('Ymd-His') . '-' . rand(100, 999)
    ];

    $_SESSION['order_data'] = $order;

    // Генерируем PDF счет
    $pdf_url = generate_simple_invoice($order);
    $order['invoice_url'] = $pdf_url;
    $_SESSION['order_data'] = $order;

    // Отправляем письма
    $to_admin = 'info@zorb.lv';
    $to_customer = $order['email'];
    
    $subject = sprintf(
        'Order %s - %s, %s %s, %d players',
        $order['order_id'],
        $order['venue'],
        $order['date'],
        $order['time'],
        $order['people']
    );

    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: ZORB Adventure <info@zorb.lv>',
        'Reply-To: info@zorb.lv'
    ];

    $message = generate_order_email_html($order);

    // Отправляем администратору
    wp_mail($to_admin, $subject, $message, $headers);
    
    // Отправляем клиенту
    wp_mail($to_customer, $subject, $message, $headers);

    wp_send_json_success([
        'message' => 'Данные сохранены и отправлены на почту',
        'order_id' => $order['order_id'],
        'invoice_url' => $pdf_url
    ]);
}

function generate_order_email_html($order) {
    $language = $order['language'];
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #4CAF50; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
            .content { padding: 20px; background: #f9f9f9; border: 1px solid #ddd; border-top: none; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; background: white; }
            th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
            th { background-color: #f5f5f5; font-weight: bold; }
            .total-row { background-color: #e8f5e8; font-weight: bold; }
            .footer { margin-top: 20px; padding: 15px; background: #eee; border-radius: 0 0 5px 5px; text-align: center; }
            .invoice-link { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 4px; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>
                <?= $language == 'ru' ? 'Подтверждение заказа ZORB' : 
                   ($language == 'en' ? 'ZORB Order Confirmation' : 'ZORB pasūtījuma apstiprinājums') ?>
            </h1>
        </div>
        
        <div class="content">
            <p>
                <?= $language == 'ru' ? 'Благодарим за бронирование! Ваш заказ подтвержден.' : 
                   ($language == 'en' ? 'Thank you for your booking! Your order has been confirmed.' : 
                   'Paldies par rezervāciju! Jūsu pasūtījums ir apstiprināts.') ?>
            </p>
            
            <h2><?= $language == 'ru' ? 'Детали заказа' : ($language == 'en' ? 'Order Details' : 'Pasūtījuma informācija') ?></h2>
            
            <table>
                <tr>
                    <th><?= $language == 'ru' ? 'Поле' : ($language == 'en' ? 'Field' : 'Lauks') ?></th>
                    <th><?= $language == 'ru' ? 'Значение' : ($language == 'en' ? 'Value' : 'Vērtība') ?></th>
                </tr>
                <tr><td><?= $language == 'ru' ? 'Номер заказа' : ($language == 'en' ? 'Order ID' : 'Pasūtījuma ID') ?></td><td><?= esc_html($order['order_id']) ?></td></tr>
                <tr><td><?= $language == 'ru' ? 'Имя' : ($language == 'en' ? 'Name' : 'Vārds') ?></td><td><?= esc_html($order['name']) ?></td></tr>
                <tr><td>Email</td><td><?= esc_html($order['email']) ?></td></tr>
                <tr><td><?= $language == 'ru' ? 'Телефон' : ($language == 'en' ? 'Phone' : 'Tālrunis') ?></td><td><?= esc_html($order['phone']) ?></td></tr>
                <tr><td><?= $language == 'ru' ? 'Адрес' : ($language == 'en' ? 'Address' : 'Adrese') ?></td><td><?= esc_html($order['address']) ?></td></tr>
                <tr><td><?= $language == 'ru' ? 'Дата' : ($language == 'en' ? 'Date' : 'Datums') ?></td><td><?= esc_html($order['date']) ?></td></tr>
                <tr><td><?= $language == 'ru' ? 'Время' : ($language == 'en' ? 'Time' : 'Laiks') ?></td><td><?= esc_html($order['time']) ?></td></tr>
                <tr><td><?= $language == 'ru' ? 'Количество человек' : ($language == 'en' ? 'Number of people' : 'Cilvēku skaits') ?></td><td><?= esc_html($order['people']) ?></td></tr>
                <tr><td><?= $language == 'ru' ? 'Локация' : ($language == 'en' ? 'Venue' : 'Vieta') ?></td><td><?= esc_html($order['venue']) ?></td></tr>
                <?php if (!empty($order['extras'])): ?>
                <tr><td><?= $language == 'ru' ? 'Дополнительно' : ($language == 'en' ? 'Extras' : 'Papildus') ?></td><td><?= esc_html(implode(', ', $order['extras'])) ?></td></tr>
                <?php endif; ?>
                <?php if (!empty($order['promocode'])): ?>
                <tr><td><?= $language == 'ru' ? 'Промокод' : ($language == 'en' ? 'Promocode' : 'Promokods') ?></td><td><?= esc_html($order['promocode']) ?></td></tr>
                <?php endif; ?>
                <tr class="total-row">
                    <td><?= $language == 'ru' ? 'Общая сумма' : ($language == 'en' ? 'Total Amount' : 'Kopējā summa') ?></td>
                    <td><?= number_format($order['amount'], 2, ',', ' ') ?> €</td>
                </tr>
            </table>

            <div style="text-align: center; margin: 20px 0;">
                <a href="<?= $order['invoice_url'] ?>" class="invoice-link" download>
                    <?= $language == 'ru' ? '📄 Скачать счет' : 
                       ($language == 'en' ? '📄 Download Invoice' : 
                       '📄 Lejupielādēt rēķinu') ?>
                </a>
            </div>

            <div class="footer">
                <h3><?= $language == 'ru' ? 'Реквизиты компании' : ($language == 'en' ? 'Company Details' : 'Uzņēmuma informācija') ?></h3>
                <?php echo do_shortcode('[company_info]'); ?>
                <p>
                    <a href="<?= home_url() ?>"><?= home_url() ?></a> | 
                    <a href="tel:+37120000000">+371 20000000</a>
                </p>
            </div>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}

function generate_simple_invoice($order_data) {
    $upload_dir = wp_upload_dir();
    $filename = 'invoice-' . $order_data['order_id'] . '.html';
    $filepath = $upload_dir['path'] . '/' . $filename;
    
    $language = $order_data['language'];
    
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Invoice <?= $order_data['order_id'] ?></title>
        <style>
            body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.4; }
            .header { text-align: center; margin-bottom: 40px; padding-bottom: 20px; border-bottom: 2px solid #333; }
            .company-info { margin-bottom: 30px; }
            .order-details { margin: 30px 0; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #333; padding: 12px; text-align: left; }
            th { background-color: #f5f5f5; font-weight: bold; }
            .total { font-weight: bold; font-size: 1.1em; background-color: #e8f5e8; }
            .footer { margin-top: 50px; padding-top: 20px; border-top: 1px solid #333; text-align: center; font-size: 0.9em; color: #666; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>INVOICE</h1>
            <h2><?= $order_data['order_id'] ?></h2>
            <p>Date: <?= date('Y-m-d H:i:s') ?></p>
        </div>
        
        <div class="company-info">
            <h3>ZORB Adventure</h3>
            <?php echo do_shortcode('[company_info]'); ?>
        </div>
        
        <div class="order-details">
            <h3><?= $language == 'ru' ? 'Информация о заказе' : ($language == 'en' ? 'Order Information' : 'Pasūtījuma informācija') ?></h3>
            <table>
                <tr>
                    <th><?= $language == 'ru' ? 'Клиент' : ($language == 'en' ? 'Customer' : 'Klients') ?></th>
                    <td><?= esc_html($order_data['name']) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= esc_html($order_data['email']) ?></td>
                </tr>
                <tr>
                    <th><?= $language == 'ru' ? 'Телефон' : ($language == 'en' ? 'Phone' : 'Tālrunis') ?></th>
                    <td><?= esc_html($order_data['phone']) ?></td>
                </tr>
                <tr>
                    <th><?= $language == 'ru' ? 'Мероприятие' : ($language == 'en' ? 'Event' : 'Pasākums') ?></th>
                    <td><?= esc_html($order_data['venue']) ?></td>
                </tr>
                <tr>
                    <th><?= $language == 'ru' ? 'Дата и время' : ($language == 'en' ? 'Date & Time' : 'Datums un laiks') ?></th>
                    <td><?= esc_html($order_data['date']) ?> <?= esc_html($order_data['time']) ?></td>
                </tr>
            </table>
        </div>
        
        <div class="order-items">
            <h3><?= $language == 'ru' ? 'Детали заказа' : ($language == 'en' ? 'Order Details' : 'Pasūtījuma detaļas') ?></h3>
            <table>
                <thead>
                    <tr>
                        <th><?= $language == 'ru' ? 'Описание' : ($language == 'en' ? 'Description' : 'Apraksts') ?></th>
                        <th><?= $language == 'ru' ? 'Количество' : ($language == 'en' ? 'Quantity' : 'Daudzums') ?></th>
                        <th><?= $language == 'ru' ? 'Цена' : ($language == 'en' ? 'Price' : 'Cena') ?></th>
                        <th><?= $language == 'ru' ? 'Сумма' : ($language == 'en' ? 'Amount' : 'Summa') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= esc_html($order_data['venue']) ?></td>
                        <td><?= esc_html($order_data['people']) ?> <?= $language == 'ru' ? 'чел.' : ($language == 'en' ? 'persons' : 'pers.') ?></td>
                        <td><?= number_format($order_data['amount'] / $order_data['people'], 2, '.', '') ?> €</td>
                        <td><?= number_format($order_data['amount'], 2, '.', '') ?> €</td>
                    </tr>
                    <?php if (!empty($order_data['extras'])): ?>
                        <?php foreach ($order_data['extras'] as $extra): ?>
                        <tr>
                            <td colspan="3"><?= esc_html($extra) ?></td>
                            <td>0.00 €</td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr class="total">
                        <td colspan="3"><strong><?= $language == 'ru' ? 'ИТОГО' : ($language == 'en' ? 'TOTAL' : 'KOPĀ') ?></strong></td>
                        <td><strong><?= number_format($order_data['amount'], 2, '.', '') ?> €</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="footer">
            <p><?= $language == 'ru' ? 'Счет действителен в течение 30 дней' : 
                   ($language == 'en' ? 'Invoice valid for 30 days' : 
                   'Rēķins ir derīgs 30 dienas') ?></p>
            <p>ZORB Adventure &copy; <?= date('Y') ?></p>
        </div>
    </body>
    </html>
    <?php
    $html = ob_get_clean();
    
    file_put_contents($filepath, $html);
    return $upload_dir['url'] . '/' . $filename;
}

// AJAX для калькулятора
add_action('wp_ajax_calculate_order', 'handle_calculator_ajax');
add_action('wp_ajax_nopriv_calculate_order', 'handle_calculator_ajax');

function handle_calculator_ajax() {
    if (!wp_verify_nonce($_POST['nonce'], 'calculator_nonce')) {
        wp_send_json_error('Ошибка безопасности');
    }
    
    $data = $_POST;
    
    error_log('Calculator AJAX data: ' . print_r($data, true));
    
    $calculated_amount = calculate_total_amount($data);
    
    wp_send_json_success(array(
        'success' => true,
        'message' => 'Расчет выполнен успешно',
        'payment_url' => '/checkout/?order_id=' . uniqid(),
        'amount' => $calculated_amount,
        'calculated_data' => $data
    ));
}

function calculate_total_amount($data) {
    $base_price = floatval($data['base_price'] ?? 0);
    $quantity = intval($data['quantity'] ?? 1);
    $extras = $data['extras'] ?? [];
    
    $total = $base_price * $quantity;
    
    foreach ($extras as $extra) {
        $total += floatval($extra['price'] ?? 0);
    }
    
    return $total;
}
?>