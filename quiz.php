<?php

/**
 * Шаблон для отображения отдельного объекта аренды
 * Template Name: Квиз
 */
$price = get_query_var('price', 0);
?>
<div class="quiz" data-price="<?php echo esc_attr($price); ?>" id="quiz">
    <div class="owl-stage">
        <div class="owl-item active">
            <div class="order-item step-one">
                <span class="step-number"><?php echo pll__('Шаг'); ?> 1</span>
                <h3><?php echo pll__('Dates and Persons'); ?></h3>
                <?php
                // Определяем сейчас (WP-временная зона)
                $ts          = current_time('timestamp');
                $currentHour = (int) date( 'H', $ts );
                $calcHour    = $currentHour + 2;

                // Если +2 ч уходит за 20:00 — берем завтра, иначе сегодня
                if ( $calcHour > 20 ) {
                    $defaultDate = date_i18n( 'd/m/Y', $ts + DAY_IN_SECONDS );
                    $defaultHour = 10;                // первый доступный час завтра
                } else {
                    $defaultDate = date_i18n( 'd/m/Y', $ts );
                    $defaultHour = max( $calcHour, 10 );
                }
                ?>

                <div class="input-group">
                    <span class="order-title"><?php echo pll__('Выбрать дату'); ?>: <small>*</small></span>
                    <p>
                        <span><!-- иконка --></span>
                        <input
                                class="select-date hasDatepicker"
                                type="text"
                                name="date"
                                id="date"
                                value="<?php echo esc_attr( $defaultDate ); ?>"
                                placeholder="dd/mm/yyyy"
                                readonly
                        />
                    </p>
                </div>
                <div class="input-group">
                    <span class="order-title"><?php echo pll__('Выбрать время'); ?>: <small>*</small></span>
                    <p>
                        <select id="time" name="time" class="select-time">
                            <?php for ($hour = 10; $hour <= 20; $hour++): ?>
                                <?php 
                                $time = sprintf("%02d:00", $hour);
                                $selected = $hour === $defaultHour ? ' selected' : '';
                                ?>
                                <option value="<?php echo $time; ?>"<?php echo $selected; ?>>
                                    <?php echo $time; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <span class="select-span"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9" /><path d="M11 8v5h5" /></g></svg></span>
                    </p>
                </div>
                <div class="input-group">
                <span class="order-title"><?php echo pll__('Кол-во персон'); ?>: <small>*</small></span>
                    <p>
                        <select class="select-people" name="people">
                            <?php for ($i = 6; $i <= 20; $i++): ?>
                                <option value="<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <span class="select-span"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="6" r="4" /><path stroke-linecap="round" d="M19.998 18q.002-.246.002-.5c0-2.485-3.582-4.5-8-4.5s-8 2.015-8 4.5S4 22 12 22c2.231 0 3.84-.157 5-.437"/></g></svg></span>
                    </p>
                </div>
            </div>
        </div>
        <div class="owl-item">
            <div class="order-item step-two">
                <span class="step-number"><?php echo pll__('Шаг'); ?> 2</span>
                <h3><?php echo pll__('Venue Type'); ?></h3>
                <div class="">
                    <div class="radio-button-group" name="group">
                        <?php
                         if (have_rows('tip_mesta_provedeniya')) :
                          while (have_rows('tip_mesta_provedeniya')) : the_row(); ?>
                            <div class="radio-item">
                                <input
                                        id="<?php the_sub_field('nazvanie'); ?>-<?php the_sub_field('czena'); ?>"
                                        data-value="<?php the_sub_field('nazvanie'); ?>"
                                        data-form_types_id="<?php the_sub_field('nazvanie'); ?>-<?php the_sub_field('czena'); ?>"
                                        value="<?php the_sub_field('nazvanie'); ?> "
                                        type="radio"
                                        name="type"
                                />
                                <label for="<?php the_sub_field('nazvanie'); ?>-<?php the_sub_field('czena'); ?>" >
                                    <?php the_sub_field('nazvanie'); ?>
                                    <span class="row-price"><?php the_sub_field('czena'); ?></span>
                                </label>
                            </div>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="owl-item">
            <div class="order-item step-three">
                <span class="step-number"><?php echo pll__('Шаг'); ?> 3</span>
                <h3><?php echo pll__('Get something extra'); ?></h3>
                <ul>
                    <?php
                    if (have_rows('kupi_chto-nibud_eshhe')) :
                    while (have_rows('kupi_chto-nibud_eshhe')) : the_row(); ?>
                        <li>
                            <input id="<?php the_sub_field('nazvanie'); ?>-<?php the_sub_field('czena'); ?>" type="checkbox" value="<?php the_sub_field('nazvanie'); ?>" name="extras[]" data-group="extras" />
                            <label for="<?php the_sub_field('nazvanie'); ?>-<?php the_sub_field('czena'); ?>" data-transfer="<?php the_sub_field('eto_transfer'); ?>">
                                <p><?php the_sub_field('nazvanie'); ?></p>
                                <span class="row-price"><?php the_sub_field('czena'); ?></span>
                            </label>
                        </li>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="owl-item">
            <div class="order-item step-four">
                <span class="step-number"><?php echo pll__('Шаг'); ?> 4</span>
                <h3><?php echo pll__('Order confirmation'); ?></h3>
                <div class="confirm-area">
                    <div>
                        <p><?php echo pll__('Event date'); ?>:</p>
                        <p class="set-date">13 <?php echo pll__('September')?></p>
                    </div>
                    <div>
                        <p><?php echo pll__('Event time'); ?>:</p>
                        <p class="set-time">20:00</p>
                    </div>
                    <div>
                        <p><?php echo pll__('Number of persons'); ?>:</p>
                        <p class="set-people">1</p>
                    </div>
                    <div>
                        <p><?php echo pll__('Venue type'); ?>:</p>
                        <p class="set-type"><?php echo pll__('Indoor venue')?></p>
                    </div>
                    <div>
                        <p><?php echo pll__('Optional add-ons'); ?>:</p>
                        <p class="set-options"><?php echo pll__('No extra option')?></p>
                    </div>
                    <div>
                        <p><?php echo pll__('Total amount'); ?>:</p>
                        <p class="total-price" id="preview-price">
                            € <span id="uyut">0</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="owl-item">
            <div class="order-item step-five">
                <span class="step-number"><?php echo pll__('Шаг'); ?> 5</span>
                <h3><?php echo pll__('Checkout&Details'); ?></h3>
                <div class="step5-inputs">
                    <div>
                        <span class="order-title"><?php echo pll__('Ваше имя'); ?>: <small>*</small></span>
                        <input type="text" id="name1" name="name" placeholder="John Doe"/>
                    </div>
                    <div>
                  <span class="order-title"><?php echo pll__('Телефон'); ?>: <small>*</small></span>
                        <input class="masked-phone" type="text" name="phone" id="phone1" placeholder="+_______"/>
                    </div>
                </div>
                <div>
                    <span class="order-title"><?php echo pll__('E-Mail'); ?>: <small>*</small></span>
                    <input type="email" id="email1" name="email" placeholder="yourmail@domain.com"/>
                </div>
                <div>
                    <span class="order-title"><?php echo pll__('Где вы сейчас?'); ?></span>
                    <input type="text" name="address" id="address1" placeholder="Pils iela 10, Riga"/>
                </div>
                <div>
                    <span class="order-title"><?php echo pll__('Промокод'); ?>:</span>
                    <div class="promocode__w">
                    <input type="text" name="promocode" id="promocode" placeholder="<?php echo pll__('Промокод'); ?>"/>
                        <button id="apply-promocode"><?php echo pll__('Использовать');?></button>
                    </div>
                    <span class="promo__text"><a href="<?php echo get_permalink(pll_get_post(1737)); ?>"><?= pll__('Условия получения скидки');?></a></span>
                </div>
                <div class="step5-inputs">
                    <div class="selector-area">
                        <span class="order-title"><?php echo pll__('Метод оплаты'); ?>:</span>
                        <select id="payment-method">
                            <option value="20"><?php echo pll__('Оплата депозита'); ?> 20%</option>
                            <option value="100"><?php echo pll__('Полная сумма'); ?> 100%</option>
                        </select>
                    </div>
                    <div class="total-amount">
                        <span class="order-title"><?php echo pll__('К оплате'); ?>:</span>
                        <p>€ <span id="final-price">0</span></p>
                    </div>
                </div>
                <div class="terms">
                    <input type="checkbox" name="gpdr_accept" value="yes" id="terms"/>
                    <label for="terms">
                        <?php echo pll__('I accept'); ?> <a href="<?php echo get_permalink(pll_get_post(1340)); ?>" target="_blank"><?php echo pll__('Terms & Conditions'); ?></a> <?php echo pll__('and'); ?>
                        <a href="<?php echo get_permalink(pll_get_post(1334)); ?>" target="_blank"><?php echo pll__('Privacy Policy'); ?></a>.
                    </label>
                </div>
                <div class="pament-type">
                    <span><?php echo pll__('We accept')?></span>
                    <ul>
                        <li><img src="https://rigazorbfootball.com/TPL/zorb/images/visa.jpg"/></li>
                        <li><img src="https://rigazorbfootball.com/TPL/zorb/images/mastercard.jpg"/></li>
                        <li><img src="https://rigazorbfootball.com/TPL/zorb/images/paypal.jpg"/></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="calc_square">
            <div class="amount__w">
                <span><?php echo pll__('Итого');?>: </span>
                <div class="amount" id="em-price"></div>
            </div>
            <div class="amount__w deposit">
                <span><?php echo pll__('Внесите 20% для резервации');?> </span>
            </div>
            <div class="calc_nav">
                <button id="calc-prev" class="nav"><?php echo pll__('prev');?></button>
                <button id="calc-next" class="nav"><?php echo pll__('next');?></button>
                <button id="calc-submit" class="nav"><?php echo pll__('submit');?></button>
            </div>
        </div>
    </div>
</div>

<script>
    const updateUnavailableTimes = (passedDate = null) => {
        let date = passedDate || $('#date').val();
        if (!date) {
            const today = new Date();
            const d = String(today.getDate()).padStart(2, '0');
            const m = String(today.getMonth() + 1).padStart(2, '0');
            const y = today.getFullYear();
            date = `${d}/${m}/${y}`;
            $('#date').val(date);
        }

        $.ajax({
            url: '/wp-admin/admin-ajax.php',
            method: 'POST',
            data: {
                action: 'get_unavailable_times',
                date: date,
            },
            success: (response) => {
                if (!response.success) return;

                const unavailable = response.data;

                // 1. Помечаем disabled/available
                $('#time option').each(function () {
                    const $opt = $(this);
                    const val  = $opt.val();

                    if (unavailable.includes(val)) {
                        $opt.prop('disabled', true)
                            .addClass('unavailable')
                            .text(`${val} — занято`);
                    } else {
                        $opt.prop('disabled', false)
                            .removeClass('unavailable')
                            .text(val);
                    }
                });

                // 2. Ставим в селект первое свободное время
                const firstFree = $('#time option:not(:disabled)').first().val();
                if (firstFree) {
                    $('#time').val(firstFree);
                }

                // 3. Обновляем сводку, если нужно
                updateSummary();
            },
        });
    };

    document.addEventListener("DOMContentLoaded", () => {
        updateUnavailableTimes(); // запускаем на старте
    });

    jQuery(document).ready(function($) {
        $('#apply-promocode').on('click', function() {
            var promoCode = $('#promocode').val().trim();
            if (promoCode === '') {
                alert('Введите промокод');
                return;
            }

            $.ajax({
                url: '/wp-admin/admin-ajax.php',
                type: 'POST',
                data: {
                    action: 'check_promo_code',
                    promocode: promoCode
                },
                beforeSend: function() {
                    $('#promocode-message').text('Проверяем...').css('color', 'blue');
                },
                success: function(response) {
                    if (response.success) {
                        let discountPercent = parseFloat(response.data.discount); // Пример: "10" => 10%
                        let fullAmount = parseFloat($('#em-price').text()); // Текущая сумма до скидки

                        let discountAmount = (fullAmount * discountPercent) / 100;
                        let newFullAmount = Math.max(fullAmount - discountAmount, 0); // Итоговая сумма

                        let newDepositAmount = (newFullAmount * 0.2).toFixed(2); // 20% депозит
                        let paymentMultiplier = parseFloat($('#payment-method').val()) / 100 || 1;
                        let finalAmount = (newFullAmount * paymentMultiplier).toFixed(2);

                        // Обновляем цены на странице
                        $('#em-price').text(newFullAmount.toFixed(2));
                        $('#preview-price').text(newFullAmount.toFixed(2));
                        $('#deposit-price').text(newDepositAmount);
                        $('#final-price').text(finalAmount);

                        alert('Промокод успешно применен! Скидка: ' + discountPercent + '%');
                    } else {
                        alert(response.data);
                    }
                }
            });
        });
    });
</script>

<style>
.step5-inputs > div {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.step5-inputs {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    width: 100%;
    box-sizing: border-box;
}

.total-amount {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 10px 0;
    box-sizing: border-box;
    max-width: 100%; /* Ограничиваем максимальную ширину */
    overflow: hidden; /* Скрываем переполнение */
}

.total-amount span.order-title {
    flex: 0 0 auto; /* Фиксируем размер заголовка */
    margin-right: 20px;
    text-align: right;
    white-space: nowrap; /* Не переносим текст */
    overflow: hidden;
    text-overflow: ellipsis;
}

.total-amount p {
    flex: 1 1 auto; /* Позволяем растягиваться */
    text-align: left;
    font-size: 18px;
    font-weight: bold;
    min-width: 100px; /* Минимально допустимая ширина */
    max-width: 200px; /* Максимально допустимая ширина */
    word-break: break-all; /* Разрываем слова при необходимости */
}

.selector-area {
    flex: 0 0 45%; /* Задаем фиксированный размер для селекта */
    margin-right: 20px;
}

@media (max-width: 768px) {
    .total-amount {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .total-amount span.order-title {
        margin-right: 0;
        text-align: left;
        margin-bottom: 5px;
    }
    
    .selector-area {
        flex: 100%;
        margin-right: 0;
    }
}

@media (max-width: 480px) {
    .total-amount p {
        max-width: 150px;
    }
}
</style>