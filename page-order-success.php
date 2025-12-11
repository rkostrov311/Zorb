<?php
/**
 * Template Name: Order Success
 */

get_header();

// Получаем данные заказа из сессии или по ID
$order_data = $_SESSION['order_data'] ?? [];
$order_id = $_GET['order_id'] ?? '';

if (empty($order_data) && $order_id) {
    // Пытаемся найти заказ в базе
    $order_post = get_page_by_title($order_id, OBJECT, 'zorb_order');
    if ($order_post) {
        $order_data = [
            'order_id' => $order_id,
            'name' => get_post_meta($order_post->ID, '_customer_name', true),
            'email' => get_post_meta($order_post->ID, '_customer_email', true),
            'phone' => get_post_meta($order_post->ID, '_customer_phone', true),
            'date' => get_post_meta($order_post->ID, '_event_date', true),
            'time' => get_post_meta($order_post->ID, '_event_time', true),
            'venue' => get_post_meta($order_post->ID, '_event_venue', true),
            'people' => get_post_meta($order_post->ID, '_number_of_people', true),
            'amount' => get_post_meta($order_post->ID, '_order_amount', true),
            'invoice_url' => get_post_meta($order_post->ID, '_invoice_url', true),
            'language' => get_post_meta($order_post->ID, '_order_language', true) ?: 'ru'
        ];
    }
}

$language = $order_data['language'] ?? 'ru';
?>

<div class="order-success-page">
    <div class="container">
        <?php if (!empty($order_data)): ?>
            <div class="success-header">
                <h1>
                    <?= $language == 'ru' ? 'Заказ подтвержден!' : 
                       ($language == 'en' ? 'Order Confirmed!' : 
                       'Pasūtījums apstiprināts!') ?>
                </h1>
                <div class="success-icon">✓</div>
            </div>

            <div class="order-summary">
                <h2><?= $language == 'ru' ? 'Детали заказа' : ($language == 'en' ? 'Order Details' : 'Pasūtījuma informācija') ?></h2>
                
                <div class="order-info-grid">
                    <div class="info-item">
                        <strong><?= $language == 'ru' ? 'Номер заказа:' : ($language == 'en' ? 'Order ID:' : 'Pasūtījuma ID:') ?></strong>
                        <span><?= $order_data['order_id'] ?></span>
                    </div>
                    <div class="info-item">
                        <strong><?= $language == 'ru' ? 'Имя:' : ($language == 'en' ? 'Name:' : 'Vārds:') ?></strong>
                        <span><?= esc_html($order_data['name']) ?></span>
                    </div>
                    <div class="info-item">
                        <strong>Email:</strong>
                        <span><?= esc_html($order_data['email']) ?></span>
                    </div>
                    <div class="info-item">
                        <strong><?= $language == 'ru' ? 'Телефон:' : ($language == 'en' ? 'Phone:' : 'Tālrunis:') ?></strong>
                        <span><?= esc_html($order_data['phone']) ?></span>
                    </div>
                    <div class="info-item">
                        <strong><?= $language == 'ru' ? 'Дата и время:' : ($language == 'en' ? 'Date & Time:' : 'Datums un laiks:') ?></strong>
                        <span><?= esc_html($order_data['date']) ?> <?= esc_html($order_data['time']) ?></span>
                    </div>
                    <div class="info-item">
                        <strong><?= $language == 'ru' ? 'Локация:' : ($language == 'en' ? 'Venue:' : 'Vieta:') ?></strong>
                        <span><?= esc_html($order_data['venue']) ?></span>
                    </div>
                    <div class="info-item">
                        <strong><?= $language == 'ru' ? 'Количество человек:' : ($language == 'en' ? 'Number of People:' : 'Cilvēku skaits:') ?></strong>
                        <span><?= esc_html($order_data['people']) ?></span>
                    </div>
                    <div class="info-item total">
                        <strong><?= $language == 'ru' ? 'Общая сумма:' : ($language == 'en' ? 'Total Amount:' : 'Kopējā summa:') ?></strong>
                        <span><?= number_format($order_data['amount'], 2, ',', ' ') ?> €</span>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
                <?php if (!empty($order_data['invoice_url'])): ?>
                    <a href="<?= $order_data['invoice_url'] ?>" class="btn btn-primary" download>
                        <?= $language == 'ru' ? '📄 Скачать счет' : 
                           ($language == 'en' ? '📄 Download Invoice' : 
                           '📄 Lejupielādēt rēķinu') ?>
                    </a>
                <?php endif; ?>
                
                <a href="<?= home_url() ?>" class="btn btn-secondary">
                    <?= $language == 'ru' ? 'Вернуться на главную' : 
                       ($language == 'en' ? 'Back to Homepage' : 
                       'Atgriezties galvenajā lapā') ?>
                </a>
            </div>

            <div class="company-details">
                <h3><?= $language == 'ru' ? 'Реквизиты компании' : ($language == 'en' ? 'Company Details' : 'Uzņēmuma informācija') ?></h3>
                <?php echo do_shortcode('[company_info]'); ?>
            </div>

        <?php else: ?>
            <div class="order-not-found">
                <h1><?= $language == 'ru' ? 'Заказ не найден' : ($language == 'en' ? 'Order Not Found' : 'Pasūtījums nav atrasts') ?></h1>
                <p><?= $language == 'ru' ? 'Пожалуйста, проверьте ссылку или обратитесь в поддержку.' : 
                       ($language == 'en' ? 'Please check the link or contact support.' : 
                       'Lūdzu, pārbaudiet saiti vai sazinieties ar atbalsta dienestu.') ?></p>
                <a href="<?= home_url() ?>" class="btn btn-primary">
                    <?= $language == 'ru' ? 'На главную' : ($language == 'en' ? 'Home' : 'Uz sākumlapu') ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.order-success-page {
    padding: 40px 0;
    min-height: 70vh;
}
.success-header {
    text-align: center;
    margin-bottom: 40px;
}
.success-icon {
    font-size: 80px;
    color: #4CAF50;
    margin: 20px 0;
}
.order-summary {
    background: #f9f9f9;
    padding: 30px;
    border-radius: 10px;
    margin-bottom: 30px;
}
.order-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 15px;
}
.info-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}
.info-item.total {
    border-top: 2px solid #333;
    font-weight: bold;
    font-size: 1.1em;
}
.action-buttons {
    text-align: center;
    margin: 30px 0;
}
.btn {
    display: inline-block;
    padding: 12px 30px;
    margin: 0 10px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}
.btn-primary {
    background: #4CAF50;
    color: white;
}
.btn-secondary {
    background: #666;
    color: white;
}
.company-details {
    margin-top: 40px;
    padding-top: 30px;
    border-top: 1px solid #ddd;
}
</style>

<?php get_footer();