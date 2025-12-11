<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package zorb
 */

get_header('custom-header');
?>

<div class="content">
    <section class="articles">
        <div class="section_in">
            <div class="articles_main">
                <div class="articles_title__link">
                    <a href="#"><h1>Mobilo atrakciju noma</h1></a>
                </div>

                <ul class="articles__list">
                    <?php
                    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

                    $args = array(
                        'post_type'      => 'rent',
                        'posts_per_page' => 6, // Количество записей на страницу
                        'post_status'    => 'publish',
                        'paged'          => $paged,
                    );

                    $rent_query = new WP_Query($args);

                    if ($rent_query->have_posts()) :
                    while ($rent_query->have_posts()) : $rent_query->the_post();
                        $terms = get_the_terms(get_the_ID(), 'rent_cat');
                        $category_list = $terms && !is_wp_error($terms) ? implode(', ', wp_list_pluck($terms, 'name')) : '';
                    ?>
                        <?= get_template_part('/card/card-products', null, ['category_list' => $category_list]);
                        ?>
                    <?php
                    endwhile;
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

                <?php
                wp_reset_postdata();
                else :
                    echo '<p>Нет данных об аренде.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>
</div>

<?php
get_footer();
?>
