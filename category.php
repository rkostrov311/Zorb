<?php get_header(); ?>

<main class="category-page">
    <h1><?php single_cat_title(); ?></h1> <!-- Название категории -->

    <?php if (have_posts()) : ?>
        <ul class="post-list">
            <?php while (have_posts()) : the_post(); ?>
                <li>
                    <a href="<?php the_permalink(); ?>">
                        <h2><?php the_title(); ?></h2>
                        <p><?php the_excerpt(); ?></p>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>

        <!-- Пагинация -->
        <div class="pagination">
            <?php the_posts_pagination(); ?>
        </div>

    <?php else : ?>
        <p>Нет записей в этой категории.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>
