<?php get_header(); ?>

<main id="front-page-main" class="home-page">
    <?php get_template_part( 'template-parts/front-page/hero' ); ?>
    <?php get_template_part( 'template-parts/front-page/philosophy' ); ?>
    <?php get_template_part( 'template-parts/front-page/services' ); ?>
    <?php get_template_part( 'template-parts/front-page/longevity' ); ?>
    <?php get_template_part( 'template-parts/front-page/featured' ); ?>
    <?php get_template_part( 'template-parts/front-page/trust' ); ?>
    <?php get_template_part( 'template-parts/front-page/care-guide' ); ?>
    <?php get_template_part( 'template-parts/front-page/testimonials' ); ?>
    <?php get_template_part( 'template-parts/front-page/newsletter' ); // Google reviews ?>
    <?php get_template_part( 'template-parts/front-page/visit' ); ?>
</main>

<?php get_footer(); ?>
