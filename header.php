<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package zorb
 */


?>

    <!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <link rel="profile" href="https://gmpg.org/xfn/11">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, user-scalable=no"/>
        <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE"/>
        <meta name="apple-mobile-web-app-capable" content="yes"/>
        <meta name="format-detection" content="telephone=no"/>
        <?php wp_head(); ?>
    </head>

    <?php
    $global = get_field('global', 'option');
    ?>


    <body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header class="header">
        <div class="section_in">
            <div class="header_main">
                <div class="header_logo"><a href="/"><img src="/wp-content/uploads/2025/02/logo.png" alt="Logotype website"></a></div>
                <nav class="header_nav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'main_menu',
                        'container'      => false,
                        'menu_class'     => 'header_nav__list',
                        'fallback_cb'    => false,
                    ));
                    ?>
                </nav>
                <div class="header_info">
                    <ul class="lang_list">
                        <?php
                        if (function_exists('pll_get_the_languages')) {
                            $languages = pll_get_the_languages(array(
                                'raw' => 1, // Получаем данные в виде массива
                                'hide_current' => 0, // Показывать текущий язык
                                'show_flags' => 1, // Включаем флаги
                                'show_names' => 0 // Отключаем названия языков
                            ));

                            if (!empty($languages)) {
                                foreach ($languages as $lang) {
                                    echo '<li>';
                                    echo '<a href="' . esc_url($lang['url']) . '" title="' . esc_attr($lang['name']) . '">';
                                    echo '<img src="' . esc_url($lang['flag']) . '" alt="' . esc_attr($lang['name']) . '">';
                                    echo '</a>';
                                    echo '</li>';
                                }
                            }
                        }
                        ?>
                    </ul>


                    <div class="header_phone"> <a href="tel:<?php echo $global['phone'];?>"><?php echo $global['phone'];?></a></div>
                    <div class="header_email"> <a href="mailto:<?php echo $global['email'];?>"><?php echo $global['email'];?></a></div>
                    <ul class="header_social__list">
                        <li> <a href="<?php echo $global['facebook'];?>"><img src="<?php echo get_template_directory_uri();?>/assets/i/svg/fb.png" alt=""></a></li>
                        <li> <a href="<?php echo $global['youtube'];?>"><img src="<?php echo get_template_directory_uri();?>/assets/i/svg/yt.png" alt=""></a></li>
                    </ul>
                </div>
                <div class="header_burger">
                    <img src="data:image/png;base64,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" alt="">
                </div>
            </div>
        </div>
    </header>
    <div class="wrapper">
        <div class="base">
<?php //if(is_front_page()) {
//    ?>
<!---->
<!--            <div class="hero">-->
<!--                <div class="video">-->
<!--                    <video autoplay loop muted playsinline class="hero__video">-->
<!--                        <source src="https://zorb.gleede.ru/wp-content/uploads/2025/03/ns_d3665064.mp4" type="video/mp4">-->
<!--                        Your browser does not support the video tag.-->
<!--                    </video>-->
<!--                </div>-->
<!--                <div class="hero__content">-->
<!--                    <h1 class="hero_title">Build Your Own</h1>-->
<!--                    <h2 class="hero_subtitle">Build Your Own</h2>-->
<!--                    <div class="hero__link">-->
<!--                        <a href="#">Go to dream</a>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            --><?php
//}
//?>
            <div class="base_in_sidebar section_in">