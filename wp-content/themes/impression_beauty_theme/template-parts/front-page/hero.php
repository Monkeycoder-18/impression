<?php $image = get_field( 'home_hero_image' ); ?>
<!-- HERO -->
<section class="home-hero">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-5">
                <?php echo wp_kses_post( get_field( 'header-hero-header' ) ); ?>
                <?php echo wp_kses_post( get_field( 'header-hero-content' ) ); ?>
                <?php impression_home_link( get_field( 'home_hero_link_1' ) ); ?>
                <?php impression_home_link( get_field( 'home_hero_link_2' ) ); ?>
            </div>
            <div class="col-lg-7">
                <?php if ( $image ) : ?>
                    <img class="home-hero-img" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
