<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package zorb
 */

$global = get_field('global', 'option');
?>






    <?php if(!is_singular('rent')) : ?>

<div class="sidebar">
    <nav class="sidebar_nav">
        <?php
            wp_nav_menu(array(
                'theme_location' => 'main_menu',
                'container'      => false,
                'menu_class'     => '',
                'fallback_cb'    => false,
            ));
        ?>
    </nav>
    <?php
    $global = get_field('global', 'option');
    $saleSlider = $global['sales'] ?? [];

    if (!empty($saleSlider) && is_array($saleSlider)) :
        ?>
        <div class="slider_post">
            <div class="swiper sliderPosts">
                <div class="swiper-wrapper">
                    <?php foreach ($saleSlider as $sale) : ?>
                        <div class="swiper-slide">
                            <a href="<?php echo esc_url($sale['link'] ?? '#'); ?>">
                                <div class="sliderPost__img">
                                    <?php if (!empty($sale['img']['url'])) : ?>
                                        <img src="<?php echo esc_url($sale['img']['url']); ?>" alt="">
                                    <?php endif; ?>
                                </div>
                                <div class="sliderPost__content">
                                    <?php if (!empty($sale['title'])) : ?>
                                        <h3><?php echo esc_html($sale['title']); ?></h3>
                                    <?php endif; ?>
                                    <?php if (!empty($sale['opisanie'])) : ?>
                                        <p><?php echo esc_html($sale['opisanie']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="sliderPosts_pagination swiper-pagination"></div>
            </div>
        </div>
    <?php
    endif;
    ?>

	<?php $gifts = $global['gifts']; ?>
    <div class="sidebar__ads">
        <h3><?php echo pll__('ПОДАРОЧНЫЕ КАРТЫ!');?></h3>
        <div class="sidebar_ads__row">
            <div class="sidebar_ads__imgs">
                <div class="sidebar__img"><img src="<?php echo $gifts['img_1'] ?>" alt=""></div>
                <div class="sidebar__img"><a href="<?php echo $gifts['link'] ?>"> <img src="<?php echo $gifts['img_2'] ?>" alt=""></a></div>
            </div>
            <div class="sidebar_ads__content">
                <p><?php echo $gifts['descr'] ?></p>
            </div>
        </div>
    </div>
</div>
</div>
    <?php endif; ?>
</div>

<div class="burger">
    <div class="burger_bg remove_burger"></div>
    <div class="burger_main">
        <div class="closeBurger remove_burger">
            <img src="data:image/png;base64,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" alt="">
        </div>
        <div class="burger_top">
            <div class="burger-logo">
                <img src="/wp-content/uploads/2025/02/logo.png">
            </div>
            <div class="burger_info">

                <ul class="lang_list">
                    <?php
                    if (function_exists('pll_the_languages')) {
                        pll_the_languages(array(
                            'show_flags' => 1,
                            'show_names' => 0,
                            'hide_current' => 0,
                        ));
                    }
                    ?>
                </ul>


                <div class="burger_phone"> <a href="tel:<?php echo $global['phone'];?>"><?php echo $global['phone'];?></a></div>
                <div class="burger_email"> <a href="mailto:<?php echo $global['email'];?>"><?php echo $global['email'];?></a></div>
                <ul class="burger_social__list">
                    <li> <a href="<?php echo $global['facebook'];?>"><img src="<?php echo get_template_directory_uri();?>/assets/i/svg/fb.png" alt=""></a></li>
                    <li> <a href="<?php echo $global['youtube'];?>"><img src="<?php echo get_template_directory_uri();?>/assets/i/svg/yt.png" alt=""></a></li>
                </ul>
            </div>


        </div>

        <nav class="burger_nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'main_menu',
                'container'      => false,
                'menu_class'     => 'burger_nav__list',
                'fallback_cb'    => false,
            ));
            ?>
        </nav>


    </div>
</div>

<footer class="footer">
    <div class="footer_top">
        <div class="section_in">
            <div class="footer_top__main">
                <div class="footer_top__link">
                    <div class="footer_topLink__icon">
                        <img src="/wp-content/uploads/2025/03/solar-phone-bold-1.png" alt="">
                    </div>
                    <p><?= pll__('звоните прямо сейчас');?>:</p>
                    <a href="tel:<?php echo $global['phone'];?>"><?php echo $global['phone'];?></a>
                </div>
                <div class="footer_top__link">
                    <div class="footer_topLink__icon">
                        <img src="/wp-content/uploads/2025/03/bi-envelope-fill-1.png" alt="">
                    </div>
                    <p><?= pll__('почта');?>:</p>
                    <a href="mailto:<?php echo $global['email'];?>"><?php echo $global['email'];?></a>
                </div>
            </div>
        </div>
    </div>
    <div class="footer__body">
        <div class="section_in">
            <div class="footer_body__main">
                <div class="footer_col__about">
                    <h6><?= $global['o_kompanii']['zagolovok'];?></h6>
                    <p><?= $global['o_kompanii']['opisanie'];?></p>
                </div>
                <div class="footer_col__contact">
                    <h6><?= pll__('Контакты');?></h6>
                    <ul>
                        <li>
                            <div class="footer_list__icon">
                                <img src="/wp-content/uploads/2025/03/bi-envelope-fill-1.png" alt="">
                            </div>
                            <div class="footer_list__link">
                                <a href="mailto:<?php echo $global['email'];?>"><?php echo $global['email'];?></a>
                            </div>
                        </li>
                        <li>
                            <div class="footer_list__icon">
                                <img src="/wp-content/uploads/2025/03/solar-phone-bold-1.png" alt="">
                            </div>
                            <div class="footer_list__link">
                                <a href="tel:<?php echo $global['phone'];?>"><?php echo $global['phone'];?></a>
                            </div>
                        </li>
                        <li>
                            <div class="footer_list__icon">
                                <img src="/wp-content/uploads/2025/03/ph-map-pin-light.png" alt="">
                            </div>
                            <div class="footer_list__link">
                                <p><?php echo $global['address']['opisanie'];?></p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="footer_col__nav">
                    <nav class="footer_nav">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'main_menu',
                            'container'      => false,
                            'menu_class'     => 'footer_nav__list',
                            'fallback_cb'    => false,
                        ));
                        ?>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="footer_bottom">
        <div class="section_in">
            <div class="footer_bottom__main">
<!--                 <p>© 2011-2025 <?php echo $global['address']['opisanie'];?></p> -->

				<a href="<?php echo get_permalink(pll_get_post(1334)); ?>"><?= pll__('Текст для подвала');?></a>
                <ul>
                    <li>
                        <a href="<?php echo get_permalink(pll_get_post(1340)); ?>"><?= pll__('Условия и положения');?></a>
                    </li>
                    <li>
                        <a href="<?php echo get_permalink(pll_get_post(3016)); ?>"><?= pll__('Политика конфиденциальности');?></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>
</div>
<div class="succes">
    <div class="succes_main">
        <p>Ваше сообщение успешно отправлено!</p>
        <div class="succes_icon">
            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
                <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
            </svg>
        </div>
    </div>
</div>
<div class="close">
    <div class="close_main">
        <p>Проверьте правильность полей!</p>
        <div class="close_icon">
            <svg class="checkmark_close" class="test-icon" width="48" height="48" viewBox="0 0 48 48" fill="none" stroke="white" stroke-width="3" stroke-dasharray="100"><circle class="close__circle" cx="26" cy="26" r="25" fill="none"/><path class="icon-path" id="check" d="M 15,15 L 32,33 M 32,15 L 15,33"></path></svg></div>
    </div>
</div>

<?php wp_footer(); ?>

</body>
</html>
