<?php
/**
 * Template Name: Спасибо
 */
if (!session_id()) {
    session_start();
}
get_header('custom-header');

$order = $_SESSION['order_data'] ?? null;
?>

<main class="content">
    <div class="container">
        <article class="page-content thank-you">
            <h1 class="page-title">Спасибо за Ваш заказ</h1><br>
            <p>Оплата прошла, ваш заказ принят и счёт отправлен на указанный при оформлении e-mail.<br>
            Если у вас есть вопросы, пожалуйста, ответьте на это письмо.</p><br>

            <?php if ($order): ?>
                <section class="order-details">
                    <h2>Детализация заказа</h2>
                    <ul>
                        <li><strong>Номер заказа:</strong> <?= date('Ymd') . '-' . substr(md5($order['email'] . $order['date']), 0, 6); ?></li>
                        <li><strong>Дата мероприятия:</strong> <?= esc_html($order['date']) ?></li>
                        <li><strong>Время:</strong> <?= esc_html($order['time']) ?></li>
                        <li><strong>Количество персон:</strong> <?= esc_html($order['people']) ?></li>
                        <li><strong>Тип площадки:</strong> <?= esc_html($order['venue']) ?></li>
                        <li><strong>Дополнительно:</strong> <?= esc_html($order['extras'] ? implode(', ', $order['extras']) : '—') ?></li>
                        <li><strong>Имя:</strong> <?= esc_html($order['name']) ?></li>
                        <li><strong>Телефон:</strong> <?= esc_html($order['phone']) ?></li>
                        <li><strong>Email:</strong> <?= esc_html($order['email']) ?></li>
                        <li><strong>Адрес:</strong> <?= esc_html($order['address']) ?></li>
                        <?php if (!empty($order['promocode'])): ?>
                            <li><strong>Промокод:</strong> <?= esc_html($order['promocode']) ?></li>
                        <?php endif; ?>
                        <li><strong>Итоговая сумма:</strong> €<?= number_format($order['amount'], 2) ?></li>
                    </ul>
                </section>
            <?php else: ?>
                <p><em>Данные заказа не найдены.</em></p>
            <?php endif; ?>
        </article>
    </div>
</main>

<?php get_footer(); ?>