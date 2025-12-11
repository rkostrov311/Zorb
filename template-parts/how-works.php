


<?php

$how = get_field('works', 'option');

if ($how) :
    ?>
    <div class="how">

        <!-- Вывод заголовка -->
        <?php if (!empty($how['zagolovok'])) : ?>
            <h2><?php echo esc_html($how['zagolovok']); ?></h2>
        <?php endif; ?>

        <!-- Вывод списка (повторитель) -->
        <?php if (!empty($how['spisok'])) : ?>
            <ul>
                <?php foreach ($how['spisok'] as $item) : ?>
                    <li>
                        <div class="howWork_item__img"><img src="<?php echo esc_url($item['kartinka']['url']); ?>">
                        </div>
                        <p><?php echo $item['zagolovok'];?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php
endif;
?>
