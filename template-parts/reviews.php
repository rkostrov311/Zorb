<?php
$reviews = get_field('reviews', 'option');
?>

<div class="reviews" style="background-image: url('/wp-content/uploads/2025/03/reviews-bg.jpg')">
    <div class="section_in">
        <div class="reviews_main">
            <h3><?php echo pll__('Reviews');?></h3>
            <div class="reviews_slider swiper">
                <div class="swiper-wrapper">
                    <?php foreach ($reviews['reviews_list'] as $review) : ?>
                        <div class="swiper-slide">
                            <div class="reviews_slide">
                                <span><?php echo $review['name'];?></span>
                                <p><?php echo $review['otzyv'];?></p>
                                <div class="author__slide">
                                    <img src="<?php echo $review['istochnik']['url'];?>" alt="">
                                    <div class="author__name"><?php echo $review['imya'];?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>