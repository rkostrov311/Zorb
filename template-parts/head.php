<?php
$thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: '/wp-content/uploads/2025/03/header-bg_1566855187_96294.jpg';
?>
<div class="pageHead" style="background-image: url('<?php echo esc_url($thumbnail_url); ?>')">
    <div class="section_in">
        <div class="pageHead__content">
            <h1><?php the_title(); ?></h1>
        </div>
    </div>
</div>
