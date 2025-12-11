<?php
/**
 * Шаблон для отображения отдельного объекта аренды
 * Template Name: Шаблон со слайдером
 */
get_header('custom-header');

$rent_data = get_field('rent');
$blocks = get_field('blocks', 'option');
$reviews = get_field('reviews', 'option');
$services = get_field('services', 'option');
$price = get_field('price');
$gallery = get_field('galereya');
set_query_var('price', $price);
$group_price = get_field('group_price');
$gif_activate = get_field('vyklyuchit_blok_gif');
$cacl_activate = get_field('vyklyuchit_blok_kalkulyatora');

$desktop_bg = esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) );

// Получаем значение кастомного поля для мобильного (замените 'mobile_field' на ваш ключ)
$mobile_bg = get_field('mobile_field')
?>

<div class="content">
    <section class="singles">
        <?php if ( !get_field('disable_1') ): ?>
		<div class="single_hero" style="background-image: url(
    <?php 
      // Если мобильное устройство — показываем мобильный фон, иначе — десктопный
      echo wp_is_mobile() && $mobile_bg['url'] ? $mobile_bg['url'] : $desktop_bg;
    ?>
  )">
                    <div class="single__content">
                    <div class="single_logo"><a href="<?php echo pll_home_url();?>"><img src="/wp-content/uploads/2025/02/logo.png" alt="Logotype website"></a></div>
                    <h1><?php echo esc_html(get_the_title()); ?></h1>
                        <p class="desc"><?php the_field('podzagolovok');?></p>
                    <div class="single_hero_btn"><a href="#quiz"><?php the_field('knopka');?></a></div>
                    <div class="scroll_icon">
                        <a href="#quiz">
                            <p><?php echo pll__('scroll')?></p>
                            <svg class="svg-inline--fa fa-arrow-down fa-w-14" aria-hidden="true" data-prefix="fa" data-icon="arrow-down" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M413.1 222.5l22.2 22.2c9.4 9.4 9.4 24.6 0 33.9L241 473c-9.4 9.4-24.6 9.4-33.9 0L12.7 278.6c-9.4-9.4-9.4-24.6 0-33.9l22.2-22.2c9.5-9.5 25-9.3 34.3.4L184 343.4V56c0-13.3 10.7-24 24-24h32c13.3 0 24 10.7 24 24v287.4l114.8-120.5c9.3-9.8 24.8-10 34.3-.4z"></path></svg>
                        </a>
                    </div>
                    </div>
                </div>
				<?php endif; ?>
		<div class="section_in description-section">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<div class="main-description">
					<?php the_content(); ?>
				</div>
			<?php endwhile; endif; ?>
		</div>
        <div class="services">
            <div class="section_in">
                    <div class="services_main">
                    <?php
                        if ($services) : ?>
                            <ul class="services__list">
                                <?php foreach ($services['services_list'] as $service) : ?>
                                    <li class="services_item">
                                        <div class="services_item__icon">
                                            <?php if (!empty($service['img'])) : ?>
                                                <img src="<?php echo esc_url($service['img']['url']); ?>" alt="">
                                            <?php endif; ?>
                                        </div>
                                        <div class="services_item__content">
                                            <?php if (!empty($service['zagolovok'])) : ?>
                                                <h3><?php echo esc_html($service['zagolovok']); ?></h3>
                                            <?php endif; ?>
                                            <?php if (!empty($service['tekst'])) : ?>
                                                <p><?php echo esc_html($service['tekst']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
            </div>
        </div>
        <?php if ( !get_field('disable_2') ): ?>
		<div class="section_in">
            <div class="templates__content__txt">
                <?php
                if (have_rows('up_content')) :
                    while (have_rows('up_content')) : the_row(); ?>
                    <div class="templates__txt"><?= the_sub_field('opisanie');?></div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
		<?php endif; ?>
		<?php
		if( !get_field('disable_3') ) {
		
			?>
		        <div class="sales" style="background-image: url('<?php the_field('sales_bg') ?>')">
            <div class="section_in">
                <div class="sales_main">
                    <div class="sales__content">
                        <div class="sales_content__head">
                            <h2><?php the_field('prices_title');?></h2>
<div class="card_row__price">
	<?php if (!empty($group_price['czena_za_cheloveka'])): ?>
		<p class="card_price">
			<span><?= pll__('Цена за человека'); ?>: </span><?= esc_html($group_price['czena_za_cheloveka']); ?> €
		</p>
	<?php endif; ?>

	<?php if (!empty($group_price['czena_za_chas'])): ?>
		<p class="card_price">
			<span><?= pll__('Цена за час'); ?>: </span><?= esc_html($group_price['czena_za_chas']); ?> €
		</p>
	<?php endif; ?>
	
		<?php if (empty($group_price)): ?>
		<p class="card_price">
			<span><?= pll__('Цена'); ?>: </span><?= the_field('price'); ?> €
		</p>
	<?php endif; ?>
</div>
                        </div>
                        <div class="sales_list__row">

                            <?php
                            if (have_rows('bloki_s_opisaniem')) :
                                while (have_rows('bloki_s_opisaniem')) : the_row(); ?>
                                    <?php
                                    $visibility = get_sub_field('visibility');
                                    if ($visibility === 'on' || $visibility === 'optionality') : ?>

                                    <div class="sales_listRow__col">
                                        <h4><?= the_sub_field('zagolovok');?></h4>
                                        <div class="sales__txt">
                                            <?php the_sub_field('opisanie');?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                <?php endwhile; ?>
                            <?php endif; ?>


                        </div>
                    </div>
<!--                    <div class="sales__img">-->
<!--                        --><?php
//
//                        $pricesImg = get_field('prices_img');
//                        ?>
<!--                        <img src="--><?php //echo $pricesImg['url'];?><!--" alt="">-->
<!--                    </div>-->
                </div>
            </div>
        </div>
		<?php
		}
		
		?>

        <div class="section_in">
            <div class="single_sale__row">
                <?php
                if (have_rows('bloki_s_opisaniem')) :
                    $i = 0; // Счетчик блоков
                    while (have_rows('bloki_s_opisaniem')) : the_row();
                        $i++;
                        ?>
                        <div class="single_sale__item">
                            <div class="single_saleHead__item">
                                <div class="single_saleHead__item__icon">
                                    <?php
                                    $image = get_sub_field('img');
                                    if (!empty($image)) : ?>
                                        <img src="<?= esc_url($image['url']); ?>" alt="<?= esc_attr($image['alt']); ?>">
                                    <?php endif; ?>
                                </div>
                                <h2><?= the_sub_field('zagolovok'); ?></h2>
                            </div>
                            <div class="single_sale__content">
                                <?php the_sub_field('opisanie'); ?>
                            </div>
                        </div>

                        <?php
                        // После 3-го блока вставляем дополнительный HTML-блок
                        $gif_img = get_field('prices_img');
                        if ($i == 3 && $gif_img && !$gif_activate) : ?>
                            <div class="single_sale__item special-block">
                                <?php

                                $gif_img = get_field('prices_img');
                                ?>
                                <img src="<?= $gif_img['url']?>" alt="">
                            </div>
                        <?php endif; ?>

                    <?php endwhile;
                endif; ?>
            </div>
        </div>
		
		

        <?php if ( !get_field('disable_6') ): ?>
        <div class="single_gallery">
            <div class="section_in">
                <div class="single_gallery">
                    <div class="single_gallery__head">
                        <h4><?php the_field('gellry_title'); ?></h4>
                        <div class="single_gallery__headTxt"><?php the_field('gallery_txt'); ?></div>
                    </div>
                    <div class="single_gallery__grid">
                        <?php
                        $gallery = get_field('galereya'); // Получаем галерею из ACF
                        if ($gallery): ?>
                            <?php foreach ($gallery as $image): ?>
                                <div class="single_galleryGrid__item">
                                    <a href="<?php echo esc_url($image['url']); ?>" data-fancybox="gallery">
                                        <img src="<?php echo esc_url($image['sizes']['medium_large']); ?>"
                                             alt="<?php echo esc_attr($image['alt']); ?>">
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Галерея пуста.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
		<?php endif; ?>

		<?php if ( !get_field('disable_4') ): ?>
        <section class="content_page">
            <div class="section_in">
                <div class="content_page__main">
                    <div class="section_in">
                        <div class="templates__content__txt">
                            <?php
                            if (have_rows('down_content')) :
                                while (have_rows('down_content')) : the_row(); ?>
                                    <div class="single_col__right">
                                        <div class="single_saleHead__item">
                                            <div class="single_saleHead__item__icon">
                                                <?php
                                                $icon = get_sub_field('ikonka');
                                                ?>
                                                <img src="<?= $icon['url'];?>">
                                            </div>
                                            <h2><?= the_sub_field('zagolovok');?></h2>
                                        </div>
                                        <?= the_sub_field('sovety');?>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
		<?php endif; ?>

        <?php get_template_part( 'template-parts/reviews' ); ?>
    </section>

    <?php if ( have_rows('list') && !get_field('disable_7') ) : ?>
        <section class="singleServices">
            <div class="section_in">
                <div class="singleServices_main">
                    <ul class="singleServices__list">
                        <?php while (have_rows('list')) : the_row(); ?>
                            <?php
                            $img = get_sub_field('img');
                            $title = get_sub_field('title');
                            $txt = get_sub_field('txt');
                            ?>
                            <?php if (!empty($img['url']) && !empty($title) && !empty($txt)) : ?>
                                <li>
                                    <div class="singleServices_item__img">
                                        <img src="<?= esc_url($img['url']); ?>" alt="<?= esc_attr($title); ?>">
                                    </div>
                                    <p><?= esc_html($title); ?></p>
                                    <span><?= esc_html($txt); ?></span>
                                </li>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </div>
        </section>
    <?php endif; ?>


    <?php get_template_part( 'template-parts/map' ); ?>
	<?php if ( !get_field('disable_5') ): ?>
    <?php get_template_part( 'template-parts/faq' ); ?>
	<?php endif; ?>
    <!-- Elfsight Reviews from Tripadvisor | Untitled Reviews from Tripadvisor -->
<!--    <script src="https://static.elfsight.com/platform/platform.js" async></script>-->
<!--    <div class="elfsight-app-13fad7b2-da3f-4314-bdcc-fe52eca4dac0" data-elfsight-app-lazy></div>-->

</div>



<?php
get_footer();
?>
