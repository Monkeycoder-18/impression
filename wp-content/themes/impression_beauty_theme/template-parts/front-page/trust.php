<?php $items = get_field( 'home_trust_items' ); ?>
<!-- CARE YOU CAN TRUST -->
<section class="home-section">
    <div class="container">
        <div class="home-title">
            <h2><?php echo esc_html( get_field( 'home_trust_heading' ) ); ?></h2>
        </div>
        <?php if ( $items ) : ?>
            <div class="home-trust">
                <div class="row g-4">
                    <?php foreach ( $items as $item ) : ?>
                        <div class="col-6 col-lg-3">
                            <?php echo impression_line_icon( $item['icon'] ?? '' ); ?>
                            <h3><?php echo esc_html( $item['title'] ); ?></h3>
                            <p><?php echo esc_html( $item['text'] ); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
