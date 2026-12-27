<?php $items = get_field( 'home_featured_items' ); ?>
<!-- FEATURED EXPERIENCES (the first treatment is the large card) -->
<section class="home-section">
    <div class="container">
        <div class="home-title">
            <h2><?php echo esc_html( get_field( 'home_featured_heading' ) ); ?></h2>
            <p><?php echo esc_html( get_field( 'home_featured_intro' ) ); ?></p>
        </div>
        <?php if ( $items ) : ?>
            <div class="home-featured">
                <?php foreach ( $items as $item ) : ?>
                    <a class="home-featured-card" href="<?php echo esc_url( $item['link']['url'] ?? '' ); ?>">
                        <?php if ( $item['image'] ) : ?>
                            <img src="<?php echo esc_url( $item['image']['url'] ); ?>" alt="" loading="lazy">
                        <?php endif; ?>
                        <div class="home-featured-text">
                            <h3><?php echo esc_html( $item['title'] ); ?></h3>
                            <p><?php echo esc_html( $item['text'] ); ?></p>
                            <span><?php echo esc_html( $item['link']['title'] ?? '' ); ?> <span aria-hidden="true">&rarr;</span></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
