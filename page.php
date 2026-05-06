<?php

get_header();


    while (have_posts()) : the_post();

    if(is_page('nosotros')){

        get_template_part('template-parts/content', 'nosotros');

    }else{

        get_template_part('template-parts/content', 'page');
    }
    endwhile;

get_footer();
?>