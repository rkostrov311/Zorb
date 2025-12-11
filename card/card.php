<?php
$image = isset($args['image']) ? $args['image'] : '';
$title = isset($args['title']) ? $args['title'] : '';
$content = isset($args['content']) ? $args['content'] : '';
$link = isset($args['link']) ? $args['link'] : '#';
?>
<a href="<?php the_permalink(); ?>">
<div class="card">
    <div class="card_img">
            <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>"/>
    </div>
    <div class="card_content">
        <div class="article_title">
            <a href="<?php echo esc_url($link); ?>">
                <h3><?php echo esc_html($title); ?></h3>
            </a>
        </div>
        <p><?php echo esc_html($content); ?></p>
        <div class="article__link">
            <a href="<?php echo esc_url($link); ?>"> <?php _e('Uzzināt vairāk »', 'your-textdomain'); ?> </a>
        </div>
    </div>
</div>
</a>
