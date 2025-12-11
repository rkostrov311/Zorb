<?php
/*
Template Name: Transfer
*/

get_header('custom-header');

$transfer = get_field('transfer');
?>

<div class="content">
    <section class="transfers">
        <div class="section_in">
            <div class="transfers_main">
                <div class="transfers__title">
                    <h1><?php echo $transfer['title'];?></h1>
                </div>
                <div class="transfers_block__img">
                    <div class="transfers_blockImg__content">
                        <?php echo $transfer['blok_s_kartinkami']['opisanie'];?>
                    </div>
                    <div class="transfers_blockImg__img">
                        <?php foreach ($transfer['blok_s_kartinkami']['kartinki'] as $listItem) : ?>
                            <img src="<?php echo $listItem['kartinka']['url'];?>" alt="">
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="transfers__content">
                    <h2><?php echo $transfer['blok_s_kartinkoj']['zagolovok'];?></h2>
                    <div class="transfers__row"> <img src="<?php echo $transfer['blok_s_kartinkoj']['kartinka']['url'];?>" alt="">
                        <div><?php echo $transfer['blok_s_kartinkoj']['opisanie'];?></div>
                    </div>
                   <?php echo $transfer['kontent'];?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>
