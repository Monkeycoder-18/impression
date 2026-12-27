<?php $items = get_field( 'home_guide_items' ); ?>
<!-- THE CARE GUIDE -->
<section class="home-section">
    <div class="container">
        <div class="home-title">
            <h2><?php echo esc_html( get_field( 'home_guide_heading' ) ); ?></h2>
            <p><?php echo esc_html( get_field( 'home_guide_intro' ) ); ?></p>
        </div>
        <?php if ( $items ) : ?>
            <div class="row g-4">
                <?php foreach ( $items as $item ) : ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="home-card home-card--cream">
                            <?php if ( $item['image'] ) : ?>
                                <img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="" loading="lazy">
                            <?php endif; ?>
                            <h3><?php echo esc_html( $item['title'] ); ?></h3>
                            <p><?php echo esc_html( $item['text'] ); ?></p>
                            <?php impression_home_link( $item['link'], $item['title'] ); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
