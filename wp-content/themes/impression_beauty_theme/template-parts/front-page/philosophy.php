<?php $image = get_field( 'home_philosophy_image' ); ?>
<!-- OUR PHILOSOPHY -->
<section class="home-section">
    <div class="container">
        <div class="home-panel home-panel--cream">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-5">
                    <?php if ( $image ) : ?>
                        <img class="home-panel-img" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" loading="lazy">
                    <?php endif; ?>
                </div>
                <div class="col-lg-7">
                    <p class="home-eyebrow"><?php echo esc_html( get_field( 'home_philosophy_eyebrow' ) ); ?></p>
                    <h2><?php echo esc_html( get_field( 'home_philosophy_heading' ) ); ?></h2>
                    <?php echo wp_kses_post( get_field( 'home_philosophy_text' ) ); ?>
                    <?php impression_home_link( get_field( 'home_philosophy_link' ) ); ?>
                </div>
            </div>
        </div>
    </div>
</section>
