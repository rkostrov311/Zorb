<?php
function kf_register_custom_post_types() {
    // CPT: Бронирования
    register_post_type('booking', array(
        'labels' => array(
            'name' => __('Бронирования', 'kotofeelgood'),
            'singular_name' => __('Бронирование', 'kotofeelgood'),
            'add_new' => __('Добавить бронирование', 'kotofeelgood'),
            'add_new_item' => __('Добавить новое бронирование', 'kotofeelgood'),
            'edit_item' => __('Редактировать бронирование', 'kotofeelgood'),
            'new_item' => __('Новое бронирование', 'kotofeelgood'),
            'view_item' => __('Посмотреть бронирование', 'kotofeelgood'),
            'search_items' => __('Искать бронирования', 'kotofeelgood'),
            'not_found' => __('Бронирований не найдено', 'kotofeelgood'),
            'not_found_in_trash' => __('В корзине нет бронирований', 'kotofeelgood'),
        ),
        'public' => false, // не показываем на фронте
        'show_ui' => true, // показываем в админке
        'show_in_menu' => true,
        'menu_position' => 25,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => array('title', 'custom-fields'),
        'capability_type' => 'post',
        'has_archive' => false,
    ));
}
add_action('init', 'kf_register_custom_post_types');

// CPT: Аренда
function register_rent_post_type() {
    $labels = array(
        'name'               => 'Аттракционы',
        'singular_name'      => 'Аттракционы',
        'menu_name'          => 'Аттракционы',
        'add_new'            => 'Добавить аттракцион',
        'add_new_item'       => 'Добавить новую аттракцион',
        'edit_item'          => 'Редактировать аттракцион',
        'new_item'           => 'Новый аттракцион',
        'view_item'          => 'Просмотреть аттракцион',
        'all_items'          => 'Все аттракционы',
        'search_items'       => 'Искать аттракцион',
        'not_found'          => 'Аттракцион не найден',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-building',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'revisions'),
        'rewrite'            => array('slug' => 'rent'),
        'has_archive'        => true,
        'show_in_rest'       => true,
    );

    register_post_type('rent', $args);
}
add_action('init', 'register_rent_post_type');

// Таксономия: Категории аренды
function register_rent_taxonomy() {
    $labels = array(
        'name'              => 'Категории аренды',
        'singular_name'     => 'Категория',
        'search_items'      => 'Искать категории',
        'all_items'         => 'Все категории',
        'edit_item'         => 'Редактировать категорию',
        'add_new_item'      => 'Добавить новую категорию',
        'menu_name'         => 'Категории',
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'rent-category'),
        'show_in_rest'      => true,
    );

    register_taxonomy('rent_category', array('rent'), $args);
}
add_action('init', 'register_rent_taxonomy');


function rent_category_add_meta_fields($term) {
    $image_id = get_term_meta($term->term_id, 'rent_category_image', true);
    $image_url = $image_id ? wp_get_attachment_url($image_id) : '';
    ?>
    <div class="form-field term-group">
        <label for="rent_category_image">Изображение категории</label>
        <input type="hidden" id="rent_category_image" name="rent_category_image" value="<?php echo esc_attr($image_id); ?>">
        <div id="rent_category_image_preview">
            <?php if ($image_url) : ?>
                <img src="<?php echo esc_url($image_url); ?>" style="max-width: 100px;">
            <?php endif; ?>
        </div>
        <button type="button" class="button upload-image">Выбрать изображение</button>
        <button type="button" class="button remove-image">Удалить</button>
    </div>
    <script>
        jQuery(document).ready(function($) {
            $('.upload-image').click(function(e) {
                e.preventDefault();
                var frame = wp.media({ title: 'Выберите изображение', button: { text: 'Выбрать' }, multiple: false });
                frame.on('select', function() {
                    var attachment = frame.state().get('selection').first().toJSON();
                    $('#rent_category_image').val(attachment.id);
                    $('#rent_category_image_preview').html('<img src="'+attachment.url+'" style="max-width: 100px;">');
                });
                frame.open();
            });
            $('.remove-image').click(function() {
                $('#rent_category_image').val('');
                $('#rent_category_image_preview').html('');
            });
        });
    </script>
    <?php
}
function rent_category_save_meta_fields($term_id) {
    if (isset($_POST['rent_category_image'])) {
        update_term_meta($term_id, 'rent_category_image', sanitize_text_field($_POST['rent_category_image']));
    }
}
function rent_category_edit_meta_fields($term) {
    rent_category_add_meta_fields($term);
}
add_action('rent_category_add_form_fields', 'rent_category_add_meta_fields');
add_action('created_rent_category', 'rent_category_save_meta_fields');
add_action('edited_rent_category', 'rent_category_save_meta_fields');
add_action('rent_category_edit_form_fields', 'rent_category_edit_meta_fields');
add_action('admin_enqueue_scripts', function($hook) {
    if (in_array($hook, ['edit-tags.php', 'term.php'])) {
        wp_enqueue_media();
    }
});

// CPT: Промокоды
function register_promo_code_post_type() {
    $labels = array(
        'name'               => 'Промокоды',
        'singular_name'      => 'Промокод',
        'menu_name'          => 'Промокоды',
        'add_new_item'       => 'Добавить новый промокод',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_icon'          => 'dashicons-tickets',
        'supports'           => array('title', 'editor', 'custom-fields'),
        'rewrite'            => array('slug' => 'promo_code'),
        'has_archive'        => true,
        'show_in_rest'       => true,
    );

    register_post_type('promo_code', $args);
}
add_action('init', 'register_promo_code_post_type');

