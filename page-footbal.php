<?php
/*
Template Name: Page List
*/

get_header('custom-header');

$blockList = get_field('blockList');

$gerbs = get_field('spisok_gerbov_city');
$pageTitle = get_field('title');
?>
    <div class="content">
        <section class="football">
            <div class="section_in">
                <div class="football__main">
                    <h1><?php echo $pageTitle;?></h1>
<?php if (!empty($gerbs)) : ?>
    <div class="ideasCity__gerb">
        <ul>
            <?php foreach ($gerbs as $gerb) : ?>
                <li>
                    <?php if (!empty($gerb['url'])) : ?>
                        <img src="<?php echo esc_url($gerb['url']); ?>" alt="<?php echo esc_attr($gerb['alt']); ?>">
                    <?php endif; ?>
                    <?php if (!empty($gerb['caption'])) : ?>
                        <p><?php echo esc_html($gerb['caption']); ?></p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


                    <ul class="football_list">
                    <?php foreach ($blockList as $block) : ?>
                        <li class="football_item">
                            <div class="football_item__img"> <img src="<?php echo $block['img']['url'];?>" alt=""></div>
                            <div class="football_item__content">
                                <?php echo $block['txt'];?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </section>
    </div>





<?php get_footer();?>