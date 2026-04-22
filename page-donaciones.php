<?php
/*
 * Template Name: Donaciones
 */

?>

<?php

get_header();

while (have_posts()) : the_post();
    get_template_part('template-parts/content', 'donaciones');

endwhile;

get_footer();
?>