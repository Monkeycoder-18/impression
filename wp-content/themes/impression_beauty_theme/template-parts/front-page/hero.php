<?php
$image  = get_field( 'home_hero_image' );
$slides = [];

// The main photo is always the first slide.
if ( $image ) {
    $slides[] = [ 'url' => $image['url'], 'alt' => $image['alt'] ];
}
foreach ( get_field( 'hero-repeater-image' ) ?: [] as $row ) {
    if ( $row['hero-slider-images'] ) {
        $slides[] = [ 'url' => $row['hero-slider-images'], 'alt' => '' ];
    }
}
?>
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
                <?php if ( $slides ) : ?>
                    <div class="home-hero-slider">
                        <?php foreach ( $slides as $i => $slide ) : ?>
                            <div class="hero-slide<?php echo $i === 0 ? ' active' : ''; ?>">
                                <img src="<?php echo esc_url( $slide['url'] ); ?>" alt="<?php echo esc_attr( $slide['alt'] ); ?>">
                            </div>
                        <?php endforeach; ?>

                        <?php if ( count( $slides ) > 1 ) : ?>
                            <div class="hero-dots">
                                <?php foreach ( $slides as $i => $slide ) : ?>
                                    <span class="hero-dot<?php echo $i === 0 ? ' active' : ''; ?>" data-index="<?php echo $i; ?>"></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
