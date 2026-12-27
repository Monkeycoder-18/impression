<?php
// Static preview of the new first fold (nav + hero),
// based on the "Imp website feeling" mockup. Hardcoded for now — wire to ACF once approved.

$img = get_template_directory_uri() . '/assets/images/home/';

$links = [
    'Home'           => home_url( '/' ),
    'Treatments'     => '#treatments',
    'Skin Longevity' => '#',
    'About'          => get_permalink( 35 ),
    'Contact'        => get_permalink( 47 ),
];
?>

<style>
.ff {
    --ff-cream:  #f6f1ea;
    --ff-sand:   #ece3d8;
    --ff-brown:  #4a3728;
    --ff-text:   #3b2f26;
    --ff-muted:  #6b5a4c;
    --ff-serif:  'Marcellus', Georgia, serif;
    --ff-sans:   'Jost', 'Inter', sans-serif;
    background: var(--ff-cream);
    color: var(--ff-text);
    font-family: var(--ff-sans);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* NAV */
.ff-nav {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: var(--ff-cream);
    border-bottom: 1px solid rgba(74, 55, 40, 0.08);
}
.ff-nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 0;
}
.ff-logo {
    color: var(--ff-text);
    text-decoration: none;
    line-height: 1;
}
.ff-logo strong {
    display: block;
    font-family: var(--ff-serif);
    font-weight: 400;
    font-size: 1.9rem;
    letter-spacing: 0.5px;
}
.ff-logo small {
    display: block;
    margin-top: 4px;
    font-size: 0.78rem;
    letter-spacing: 1.5px;
    color: var(--ff-muted);
}
.ff-logo:hover { color: var(--ff-text); }

.ff-menu {
    display: flex;
    align-items: center;
    gap: 36px;
    list-style: none;
    margin: 0;
    padding: 0;
}
.ff-menu a {
    color: var(--ff-text);
    text-decoration: none;
    font-size: 0.9rem;
    letter-spacing: 0.4px;
}
.ff-menu a:hover { color: var(--ff-muted); }

.ff-btn {
    display: inline-block;
    background: var(--ff-brown);
    color: #fff !important;
    text-decoration: none;
    font-size: 0.78rem;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    padding: 11px 26px;
    border-radius: 50px;
    transition: background 0.25s ease;
}
.ff-btn:hover { background: #2f2219; }

.ff-burger {
    background: none;
    border: 0;
    padding: 6px;
    color: var(--ff-text);
}
.ff-mobile-menu {
    list-style: none;
    padding: 0 0 18px;
    margin: 0;
}
.ff-mobile-menu a {
    display: block;
    padding: 10px 0;
    color: var(--ff-text);
    text-decoration: none;
    border-top: 1px solid rgba(74, 55, 40, 0.08);
}

/* HERO */
.ff-hero {
    position: relative;
    flex: 1;
    min-height: 480px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: var(--ff-sand);
}
.ff-hero-img {
    position: absolute;
    top: 0;
    right: 0;
    width: 56%;
    height: 100%;
    object-fit: cover;
    object-position: 50% 20%;
}
.ff-hero::after {
    /* fade the photo into the cream on the left so the text stays readable */
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to right, var(--ff-sand) 44%, rgba(236, 227, 216, 0.55) 50%, rgba(236, 227, 216, 0) 60%);
    pointer-events: none;
}
.ff-hero .container {
    position: relative;
    z-index: 1;
}
.ff-hero-text {
    max-width: 470px;
    padding: 60px 0;
}
.ff-hero h1 {
    font-family: var(--ff-serif) !important;
    font-weight: 400;
    font-size: clamp(2rem, 3.4vw, 3.1rem);
    line-height: 1.18;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--ff-text);
    margin-bottom: 22px;
}
.ff-hero p {
    font-size: 1rem;
    line-height: 1.7;
    color: var(--ff-muted);
    margin-bottom: 30px;
}

/* MOBILE — image on top, text below, like the phone mockup */
@media (max-width: 991.98px) {
    .ff { min-height: 0; }
    .ff-logo strong { font-size: 1.6rem; }
    .ff-hero {
        flex-direction: column;
        align-items: stretch;
        min-height: 0;
    }
    .ff-hero::after { display: none; }
    .ff-hero-img {
        position: static;
        width: 100%;
        height: 300px;
        object-position: 30% 15%;
    }
    .ff-hero-text { padding: 32px 0 40px; }
}
</style>

<div class="ff">

    <!-- NAV -->
    <nav class="ff-nav">
        <div class="container">
            <div class="ff-nav-inner">
                <a class="ff-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <strong>Impression</strong>
                    <small>Face &amp; Body Care</small>
                </a>

                <div class="d-none d-lg-flex align-items-center" style="gap: 40px;">
                    <ul class="ff-menu">
                        <?php foreach ( $links as $label => $url ) : ?>
                            <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="ff-btn" href="<?php echo esc_url( get_permalink( 47 ) ); ?>">Book Now</a>
                </div>

                <button class="ff-burger d-lg-none" type="button"
                        data-bs-toggle="collapse" data-bs-target="#ffMobileMenu"
                        aria-controls="ffMobileMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>

            <div class="collapse d-lg-none" id="ffMobileMenu">
                <ul class="ff-mobile-menu">
                    <?php foreach ( $links as $label => $url ) : ?>
                        <li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
                    <?php endforeach; ?>
                    <li class="pt-2"><a class="ff-btn" href="<?php echo esc_url( get_permalink( 47 ) ); ?>">Book Now</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="ff-hero">
        <img class="ff-hero-img" src="<?php echo esc_url( $img . 'hero.jpg' ); ?>" alt="">

        <div class="container">
            <div class="ff-hero-text">
                <h1>Natural care for a healthier, younger you</h1>
                <p>Face and body treatments designed to enhance your natural beauty, support healthy-looking skin and help you feel your best — at every stage.</p>
                <a class="ff-btn" href="#treatments">Explore Treatments</a>
            </div>
        </div>
    </section>

</div>

