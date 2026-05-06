
<main id="nosotros">
    <article id="post-<?php the_id();?>" <?php post_class();?>>
    <div class="entry-header">
    <h1><?php the_title();?></h1>
    </div>
    <div class="entry-content">
        
        <?php the_content();?>
        
    </div>
    <section class="info-principal">
        <div class="imagen">
            <?php if( get_field('imagen_de_cabecera') ): ?>
                <img class="img-fluid" src="<?php the_field('imagen_de_cabecera'); ?>" />
            <?php endif; ?>
        </div>
        <div class="bloque_1">
            <?php
            the_field('bloque_1');
            ?>
        </div>
        <div class="bloque_2">
            <?php
            the_field('bloque_2');
            ?>
        </div>
        <div class="imagen2">
            <?php if( get_field('imagen_secundaria') ): ?>
                <img class="img-fluid" src="<?php the_field('imagen_secundaria'); ?>" />
            <?php endif; ?>
        </div>
        
    </section>
</article>
</main>
