<?php
// Регистрация Custom Post Type для заказов
function register_order_post_type() {
    $labels = array(
        'name' => 'Orders',
        'singular_name' => 'Order',
        'add_new' => 'Add New Order',
        'add_new_item' => 'Add New Order',
        'edit_item' => 'Edit Order',
        'new_item' => 'New Order',
        'view_item' => 'View Order',
        'search_items' => 'Search Orders',
        'not_found' => 'No orders found',
        'not_found_in_trash' => 'No orders found in Trash'
    );

    $args = array(
        'labels' => $labels,
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 25,
        'menu_icon' => 'dashicons-cart',
        'supports' => array('title', 'custom-fields'),
        'rewrite' => false
    );

    register_post_type('zorb_order', $args);
}
add_action('init', 'register_order_post_type');

// Добавляем колонки в админку для заказов
function add_order_columns($columns) {
    return array(
        'cb' => '<input type="checkbox" />',
        'title' => 'Order ID',
        'customer_name' => 'Customer',
        'customer_email' => 'Email',
        'order_date' => 'Event Date',
        'order_amount' => 'Amount',
        'order_status' => 'Status',
        'date' => 'Created'
    );
}
add_filter('manage_zorb_order_posts_columns', 'add_order_columns');

function populate_order_columns($column, $post_id) {
    switch ($column) {
        case 'customer_name':
            echo get_post_meta($post_id, '_customer_name', true);
            break;
        case 'customer_email':
            echo get_post_meta($post_id, '_customer_email', true);
            break;
        case 'order_date':
            $date = get_post_meta($post_id, '_event_date', true);
            $time = get_post_meta($post_id, '_event_time', true);
            echo $date . ' ' . $time;
            break;
        case 'order_amount':
            echo get_post_meta($post_id, '_order_amount', true) . ' €';
            break;
        case 'order_status':
            $status = get_post_meta($post_id, '_order_status', true);
            echo ucfirst($status ?: 'pending');
            break;
    }
}
add_action('manage_zorb_order_posts_custom_column', 'populate_order_columns', 10, 2);