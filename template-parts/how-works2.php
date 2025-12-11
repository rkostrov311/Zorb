


<?php

$how2 = get_field('works_2', 'option');

if ($how2) :
    ?>
    <div class="how2">
        <?php if (!empty($how2['zagolovok'])) : ?>
            <h2><?php echo esc_html($how2['zagolovok']); ?></h2>
        <?php endif; ?>
        <?php if (!empty($how2['spisok'])) : ?>
            <ul>
                <?php foreach ($how2['spisok'] as $item) : ?>
                    <li>
                        <div class="howWork_item__img"><img src="<?php echo esc_url($item['kartinka']['url']); ?>">
                        </div>
                        <p class="small_txt"><?php echo $item['zagolovok'];?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
<?php
endif;
?>
