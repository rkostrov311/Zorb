<?php
/*
Template Name: Default Page Template
*/

get_header('custom-header');

$title = get_field('title');
?>
    <div class="content">
        <section class="templates">
            <div class="section_in">
                <div class="templates__main">
                    <div class="templates__head">
                        <h1><?php echo $title;?></h1>
                    </div>
                    <div class="templates__content">
                        <?php echo the_content();?>
                    </div>
                </div>
            </div>
        </section>
    </div>





<?php get_footer();?>