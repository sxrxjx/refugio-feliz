<?php
/*
 * Template Name: Animales
 */

?>
<main id="animales" class="site-main">

<?php

get_header();

while (have_posts()) : the_post();
    get_template_part('template-parts/content', 'animales');

endwhile;
?>
</main>

<?php
get_footer();
?>