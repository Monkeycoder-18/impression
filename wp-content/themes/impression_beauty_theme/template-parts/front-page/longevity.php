<?php $items = get_field( 'home_longevity_items' ); ?>
<!-- THE ART OF SKIN LONGEVITY -->
<section class="home-section">
    <div class="container">
        <div class="home-panel home-panel--beige">
            <div class="row align-items-center g-4">
                <div class="col-lg-4">
                    <h2><?php echo esc_html( get_field( 'home_longevity_heading' ) ); ?></h2>
                    <p class="mb-0"><?php echo esc_html( get_field( 'home_longevity_intro' ) ); ?></p>
                </div>
                <?php if ( $items ) : ?>
                    <div class="col-lg-8">
                        <div class="home-pillars">
                            <?php foreach ( $items as $item ) : ?>
                                <div>
                                    <h3><?php echo esc_html( $item['title'] ); ?></h3>
                                    <p><?php echo esc_html( $item['text'] ); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
