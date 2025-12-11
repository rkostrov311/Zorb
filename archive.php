<?php
/*
Template Name: HOME
*/

get_header('custom-header');
?>

<div class="content" style="width: 100%">
    <section class="articles">
        <div class="section_in">
            <div class="articles_main">

                <ul class="articles__list">
                    <?php
                    // Определяем текущую категорию из параметра запроса (если есть)
                    $current_category_slug = get_query_var('rent_category'); // Slug категории

                    // Устанавливаем параметры запроса
                    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                    $posts_per_page = 9;

                    $args = array(
                        'post_type'      => 'rent',
                        'posts_per_page' => $posts_per_page,
                        'post_status'    => 'publish',
                        'paged'          => $paged,
                    );

                    // Если передана категория - добавляем её в запрос
                    if (!empty($current_category_slug)) {
                        $args['tax_query'] = array(
                            array(
                                'taxonomy' => 'rent_category', // Укажите ваш таксономический ключ
                                'field'    => 'slug',
                                'terms'    => $current_category_slug,
                            ),
                        );
                    }

                    $rent_query = new WP_Query($args);

                    if ($rent_query->have_posts()) :
                        while ($rent_query->have_posts()) : $rent_query->the_post();


                            $categories = get_the_terms(get_the_ID(), 'rent_category'); // Укажите ваш таксономический ключ
                            $category_names = $categories ? wp_list_pluck($categories, 'name') : [];
                            $category_list = !empty($category_names) ? implode(', ', $category_names) : 'Без категории';
                            ?>
                            <?= get_template_part('/card/card-products', null, ['category_list' => $category_list]);
                            ?>
                        <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        echo '<p>Нет данных об аренде.</p>';
                    endif;
                    ?>
                </ul>

                <!-- Пагинация -->
                <div class="pagination">
                    <?php
                    echo paginate_links(array(
                        'total'   => $rent_query->max_num_pages,
                        'current' => max(1, get_query_var('paged')),
                        'format'  => '?paged=%#%',
                        'prev_text' => __('« ', 'your-textdomain'),
                        'next_text' => __(' »', 'your-textdomain'),
                    ));
                    ?>
                </div>

            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>
