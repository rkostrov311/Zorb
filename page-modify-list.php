<?php
/*
Template Name: Page List Modify
*/

get_header('custom-header');

$blockList = get_field('blockList');
$pageTitle = get_field('title');
$pageDescription = get_field('description');
?>

    <div class="content">
        <section class="ads">
            <div class="section_in">
                <div class="adss_main">
                    <div class="ads_title">
                        <h1><?= $pageTitle; ?></h1>
                        <?php if (!empty($pageDescription)) : ?>
                            <p><?php echo $pageDescription; ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($blockList) && is_array($blockList)) : ?>
                        <ul class="ads__list">
                            <?php foreach ($blockList as $block) : ?>
                                <li class="ads_list__item">
                                    <?php if (!empty($block['title'])) : ?>
                                        <h3><?= $block['title']; ?></h3>
                                    <?php endif; ?>
                                    <div class="ads_listItem__img">
                                        <?php if (!empty($block['img']['url'])) : ?>
                                            <img src="<?= $block['img']['url']; ?>" alt="<?= $block['title']; ?>">
                                        <?php endif; ?>
                                        <?php if (!empty($block['tel'])) : ?>
                                            <div class="ads__phone"> <?= $block['tel']; ?> </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($block['txt'])) : ?>
                                        <div class="ads__txt">
                                            <?= $block['txt']; ?>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </div>

<?php get_footer(); ?>