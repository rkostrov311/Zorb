<section class="faq">
  <div class="section_in">
    <div class="faq_main">
      <h4><?php echo pll__('Frequently asked questions'); ?></h4>
      <div class="faq__list">
        <?php if (have_rows('questions')): ?>
          <?php while (have_rows('questions')):
        the_row();
        $icon = get_sub_field('icon');
?>
            <div class="faq_item">
              <div class="faq_item__head">
                <?php if ($icon && !empty($icon['url'])): ?>
                  <img class="faq_item__icon" 
                       src="<?php echo esc_url($icon['url']); ?>" 
                       alt="<?php echo esc_attr($icon['alt'] ? : ''); ?>">
                <?php
        endif; ?>
                <span class="faq_item__title"><?php the_sub_field('title'); ?></span>
              </div>
              <div class="faq_item__content"><?php the_sub_field('txt'); ?></div>
            </div>
          <?php
    endwhile; ?>
        <?php
endif; ?>
      </div>
      <div class="faq_action__btn">
        <div class="single_hero_btn">
          <a href="#quiz"><?php the_field('knopka'); ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
jQuery(document).ready(function($) {
  $(".faq_item__head").on("click", function() {
    var content    = $(this).next(".faq_item__content");
    var parentItem = $(this).closest(".faq_item");

    // Закрываем все остальные
    $(".faq_item").not(parentItem).removeClass("active");
    $(".faq_item__content").not(content).slideUp(300);

    // Открываем текущий
    content.slideToggle(300);
    parentItem.toggleClass("active");
  });
});
</script>
