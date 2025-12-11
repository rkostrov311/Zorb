<?php
/**
 * Шаблон страницы 404
 *
 * @package zorb
 */

get_header('custom-header');
?>

    <main id="primary" class="site-main" style="width: 100%;">
        <section class="error-404 not-found" style="text-align: center; padding: 100px 20px;">
            <div class="container">
                <h1 class="page-title" style="font-size: 6rem; margin-bottom: 20px;">404</h1>
                <h2 style="font-size: 2rem; margin-bottom: 30px;">
                    <?= pll__('Страница не найдена'); ?>
                </h2>
                <p style="font-size: 1.2rem; margin-bottom: 40px;">
                    <?= pll__('Похоже, вы попали не туда. Возможно, страница была удалена или никогда не существовала. Вернитесь на главную страницу'); ?>
                </p>

                <a href="<?= esc_url(home_url('/')); ?>" class="btn-404" style="display: inline-block; padding: 15px 30px; font-size: 1.2rem; background-color: #28a745; color: white; text-decoration: none; border-radius: 8px; margin-bottom: 20px;">
                    <?= pll__('На главную'); ?>
                </a>
            </div>
        </section>
    </main>

<?php
get_footer();
