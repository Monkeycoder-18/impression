<?php $services = get_field( 'services-repeater' ); ?>
<!-- EXPLORE OUR CARE -->
<section class="home-section" id="treatments">
    <div class="container">
        <div class="home-title">
            <h2><?php echo esc_html( get_field( 'home_services_heading' ) ); ?></h2>
            <?php echo wp_kses_post( get_field( 'home_services_intro' ) ); ?>
        </div>
        <?php if ( $services ) : ?>
            <div class="row g-4">
                <?php foreach ( $services as $service ) : ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="home-card">
                            <?php if ( $service['service-image'] ) : ?>
                                <img src="<?php echo esc_url( $service['service-image'] ); ?>" alt="" loading="lazy">
                            <?php endif; ?>
                            <h3><?php echo esc_html( $service['service-title'] ); ?></h3>
                            <p class="home-card-tagline"><?php echo esc_html( $service['service-tagline'] ); ?></p>
                            <p><?php echo esc_html( $service['service-description'] ); ?></p>
                            <?php impression_home_link( [ 'url' => $service['service-link'], 'title' => 'Discover Care' ], $service['service-title'] ); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
