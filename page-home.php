<?php
/*
Template Name: HOME
*/

get_header('custom-header');
?>

<div class="content" style="width: 100%">
    <!--    <div class="home_works">-->
    <!--        <div class="section_in">-->
    <!--            <div class="home_works__main">-->
    <!--                --><?php //get_template_part( 'template-parts/how', 'works' );?>
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--    <div class="home_cats">-->
    <!--        <div class="section_in">-->
    <!--                <div class="home_cats__main">-->
    <!--                    --><?php //get_template_part( 'template-parts/home', 'cat' );?>
    <!--                </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--    <div class="home_works">-->
    <!--        <div class="section_in">-->
    <!--            <div class="home_works__main">-->
    <!--                --><?php //get_template_part( 'template-parts/how', 'works2' );?>
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <section class="articles">
        <div class="section_in">
            <div class="articles_main">
                <h1><?= the_title();?></h1>

                <ul class="articles__list">
                    <?php
                    $args = array(
                        'post_type'      => 'rent',
                        'posts_per_page' => -1, // Выводим все посты
                        'post_status'    => 'publish',
                    );

                    $rent_query = new WP_Query($args);

                    if ($rent_query->have_posts()) :
                        while ($rent_query->have_posts()) : $rent_query->the_post();
                            $categories = get_the_terms(get_the_ID(), 'rent_category');
                            $category_names = $categories ? wp_list_pluck($categories, 'name') : [];
                            $category_list = !empty($category_names) ? implode(', ', $category_names) : 'Без категории';

                            $price = get_field('price');

							if (is_numeric($price)) {
							    $formatted_price = number_format((float)$price, 0, '.', ' ') . ' €';
							} else {
							    $formatted_price = 'Цена не указана';
							}

                            $description = get_the_excerpt();
                            $short_description = wp_trim_words($description, 15, '...');

                            ?>
                            <?= get_template_part('/card/card-products', null, ['category_list' => $category_list]); ?>
                        <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        echo '<p>Нет данных об аренде.</p>';
                    endif;
                    ?>

                </ul>



            </div>
        </div>
    </section>
</div>


<?php get_footer(); ?>
