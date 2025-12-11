<?php
/*
Template Name: Ideas city
*/

get_header('custom-header');

$gerbs = get_field('spisok_gerbov');
$blockList = get_field('block_list');
?>
<div class="content">
            <section class="ideas_city">
              <div class="section_in">
                <div class="ideasCity__main">
                  <div class="ideasCity__head">
                    <?php echo the_content();?>
                  </div>
                    <?php if (!empty($gerbs)) : ?>
                        <div class="ideasCity__gerb">
                            <ul>
                                <?php foreach ($gerbs as $gerb) : ?>
                                    <li>
                                        <?php if (!empty($gerb['img'])) : ?>
                                            <img src="<?php echo esc_url($gerb['img']['url']); ?>" alt="<?php echo esc_attr($gerb['title']); ?>">
                                        <?php endif; ?>
                                        <p><?php echo esc_html($gerb['title']); ?></p>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($blockList)) : ?>
                        <div class="delivery_main__list">
                            <ul>
                                <?php foreach ($blockList as $block) : ?>
                                    <li class="delivery_list__item">
                                        <div class="delivery_itemImg__w">
                                            <?php if (!empty($block['headtitle'])) : ?>
                                                <p><?php echo esc_html($block['headtitle']); ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($block['img'])) : ?>
                                                <div class="delivery_item__img">
                                                    <img src="<?php echo esc_url($block['img']['url']); ?>" alt="<?php echo esc_attr($block['title']); ?>">
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="delivery_item__content">
                                            <?php if (!empty($block['title'])) : ?>
                                                <h3><?php echo esc_html($block['title']); ?></h3>
                                            <?php endif; ?>
                                            <?php if (!empty($block['txt'])) : ?>
                                                <p><?php echo esc_html($block['txt']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                </div>
              </div>
            </section>
          </div>





<?php get_footer();?>