<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php wp_footer(); ?>
</body>
    <footer id="footer" class="container-fluid">
        <div class="cuadricula-footer row w-75 align-items-center">
            <div id="widget_contacto" class="col-md-8">
                <?php if (is_active_sidebar('footer-contacto')) : ?>
                    <?php dynamic_sidebar('footer-contacto'); ?>
                <?php endif; ?>
            </div>
            <div class="menu-secundario col-md-4">
                <?php
                    wp_nav_menu(array('theme_location' => 'menu-secundario',
                        'container' => false,
                        'items_wrap' => '<ul>%3$s</ul>'
                    ));
                ?>
            </div>
                
            <div class="copy">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name');?> Todos los derechos reservados </p>
            </div>
        </div>

    </footer>
    
</body>
</html>