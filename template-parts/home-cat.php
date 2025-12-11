<?php
$categories = get_terms([
    'taxonomy'   => 'rent_category',
    'hide_empty' => false,
]);

if (!empty($categories) && !is_wp_error($categories)) {
    foreach ($categories as $category) {
        $category_link = get_term_link($category);
        $image_id = get_term_meta($category->term_id, 'rent_category_image', true);
        $image_url = $image_id ? wp_get_attachment_url($image_id) : 'https://via.placeholder.com/150';

        ?>
        <div class="cardCat">
            <a href="<?php echo esc_url($category_link); ?>">
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($category->name); ?>">
                <span class="cardCat__title"><?php echo esc_html($category->name); ?></span>
            </a>
        </div>
        <?php
    }
}
?>
