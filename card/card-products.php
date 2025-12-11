<?php
$group_price = get_field('group_price');
$price_default = get_field('price');
?>

<li>
    <a href="<?php the_permalink(); ?>">
        <div class="card">
            <h3><?php the_field('card_title'); ?></h3>
            <div class="card_img">
				<p class="card_category"><?php echo esc_html($args['category_list']); ?></p>
                <?php $card_img = get_field('card_img'); ?>
                <img src="<?php echo esc_url($card_img['url']); ?>" alt="<?php the_title(); ?>">
            </div>
            <div class="card_content">
                <h3><?php the_field('podzagolovok'); ?></h3>
                <p class="card_txt"><?php the_field('card_txt'); ?></p>

                <div class="card_row__price">
                    <?php if (!empty($group_price['czena_za_cheloveka'])): ?>
                        <p class="card_price">
                            <span><?= pll__('Цена за человека'); ?>: </span><?= esc_html($group_price['czena_za_cheloveka']); ?> €
                        </p>
                    <?php endif; ?>

                    <?php if (!empty($group_price['czena_za_chas'])): ?>
                        <p class="card_price">
                            <span><?= pll__('Цена за час'); ?>: </span><?= esc_html($group_price['czena_za_chas']); ?> €
                        </p>
                    <?php endif; ?>

                    <?php if (empty($group_price['czena_za_cheloveka']) && empty($group_price['czena_za_chas'])): ?>
                        <p class="card_price">
                            <span><?= pll__('Цена'); ?>: </span><?= esc_html($price_default); ?> €
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </a>
</li>