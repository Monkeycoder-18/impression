<?php $image = get_field( 'home_visit_image' ); ?>
<!-- VISIT US -->
<section class="home-section home-section--last">
    <div class="container">
        <div class="home-panel home-panel--beige">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-5">
                    <?php if ( $image ) : ?>
                        <img class="home-panel-img" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" loading="lazy">
                    <?php endif; ?>
                </div>
                <div class="col-lg-7">
                    <h2><?php echo esc_html( get_field( 'home_visit_heading' ) ); ?></h2>
                    <?php echo wp_kses_post( get_field( 'home_visit_text' ) ); ?>
                    <?php impression_home_link( get_field( 'home_visit_link_1' ) ); ?>
                    <?php impression_home_link( get_field( 'home_visit_link_2' ) ); ?>
                </div>
            </div>
        </div>
    </div>
</section>
