<?php
/*
Template Name: Page List Content
*/

get_header('custom-header');

$blockList = get_field('blockList');
$pageTitle = get_field('title');
$pageImg = get_field('img');
?>

<div class="content">
    <section class="pages">
        <div class="section_in">
            <div class="pages_main">
                <div class="pages_head">
                    <?php if (!empty($pageTitle)) : ?>
                        <h1><?php echo esc_html($pageTitle); ?></h1>
                    <?php endif; ?>
                    <?php if (!empty($pageImg['url'])) : ?>
                        <img src="<?php echo esc_url($pageImg['url']); ?>" alt="">
                    <?php endif; ?>
                </div>
                <div class="pages_content">
                    <?php the_content(); ?>
                </div>
                <?php if (!empty($blockList) && is_array($blockList)) : ?>
                    <div class="pages_list">
                        <ul>
                            <?php foreach ($blockList as $block) : ?>
                                <li class="rows">
                                    <div class="rows_content">
                                        <?php if (!empty($block['title'])) : ?>
                                            <h3><?php echo esc_html($block['title']); ?></h3>
                                        <?php endif; ?>
                                        <?php if (!empty($block['short'])) : ?>
                                            <?php echo wp_kses_post($block['short']); ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($block['img']['url'])) : ?>
                                        <div class="rows__img">
                                            <img src="<?php echo esc_url($block['img']['url']); ?>" alt="">
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($block['txt'])) : ?>
                                        <div class="rows__txt">
                                            <?php echo wp_kses_post($block['txt']); ?>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
