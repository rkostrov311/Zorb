<?php
$global = get_field('global', 'option');
$how = $global['kak_my_rabotaem'];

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
                    <li><?php echo esc_html($item['text']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php
endif;
?>
