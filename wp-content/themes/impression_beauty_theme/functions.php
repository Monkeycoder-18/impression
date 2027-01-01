<?php

// ──────────────────────────────────────────────
// Theme Setup
// ──────────────────────────────────────────────
function impression_beauty_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ] );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'impression_beauty_theme' ),
        'footer'  => __( 'Footer Navigation',  'impression_beauty_theme' ),
    ] );
}
add_action( 'after_setup_theme', 'impression_beauty_setup' );


// ──────────────────────────────────────────────
// Enqueue Styles & Scripts
// ──────────────────────────────────────────────
function impression_beauty_enqueue_assets() {

    // Google Fonts – Poppins
    wp_enqueue_style(
        'impression-google-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap',
        [],
        null
    );

    // Bootstrap 5.3.3 CSS
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        [],
        '5.3.3'
    );

    // Theme main stylesheet (load after bootstrap so overrides apply)
    wp_enqueue_style(
        'impression-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [ 'bootstrap' ],
        filemtime( get_template_directory() . '/assets/css/main.css' )
    );

    // Bootstrap 5.3.3 JS bundle (footer)
    wp_enqueue_script(
        'bootstrap-bundle',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        '5.3.3',
        true
    );

    // Custom JS (footer, depends on bootstrap)
    wp_enqueue_script(
        'impression-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [ 'bootstrap-bundle' ],
        filemtime( get_template_directory() . '/assets/js/main.js' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'impression_beauty_enqueue_assets' );


// ──────────────────────────────────────────────
// Bootstrap Nav Walker
// Only overrides start_lvl/end_lvl so the submenu <ul> gets
// Bootstrap's 'dropdown-menu' class. All <li>/<a> classes are
// still applied by the filters below via the parent start_el().
// Passing an INSTANCE to wp_nav_menu() is what makes
// $args->walker an object so has_children is readable in filters.
// ──────────────────────────────────────────────
class Impression_Beauty_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '<ul class="dropdown-menu">';
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        $output .= '</ul>';
    }
}

// ──────────────────────────────────────────────
// Bootstrap Nav Classes (primary menu only)
// ──────────────────────────────────────────────

// <li> classes: nav-item, dropdown (when has children), ms-lg-3 (for btn items)
add_filter( 'nav_menu_css_class', function( $classes, $item, $args, $depth ) {
    if ( ! isset( $args->theme_location ) || $args->theme_location !== 'primary' ) {
        return $classes;
    }

    if ( $depth === 0 ) {
        $classes[] = 'nav-item';
        if ( $args->walker->has_children ) {
            $classes[] = 'dropdown';
        }
        if ( in_array( 'btn-beauty', (array) $item->classes, true ) ) {
            $classes[] = 'ms-lg-3';
        }
    }

    return $classes;
}, 10, 4 );

// <a> attributes: nav-link / dropdown-toggle / btn btn-beauty / dropdown-item
add_filter( 'nav_menu_link_attributes', function( $atts, $item, $args, $depth ) {
    if ( ! isset( $args->theme_location ) || $args->theme_location !== 'primary' ) {
        return $atts;
    }

    if ( $depth === 0 ) {
        if ( in_array( 'btn-beauty', (array) $item->classes, true ) ) {
            $atts['class'] = 'btn btn-beauty';
        } elseif ( $args->walker->has_children ) {
            $atts['class']          = 'nav-link dropdown-toggle';
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['aria-expanded']  = 'false';
        } else {
            $atts['class'] = 'nav-link';
        }
    } else {
        $atts['class'] = 'dropdown-item';
    }
 
    return $atts;
}, 10, 4 );

// Fallback nav when no menu is assigned in WP admin
function impression_beauty_nav_fallback() {
    echo '<ul class="navbar-nav ms-auto align-items-lg-center">';
    echo '<li class="nav-item"><a class="nav-link" href="' . esc_url( home_url( '/' ) ) . '">Shop</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="#">Skin Care</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="#">Makeup</a></li>';
    echo '<li class="nav-item"><a class="nav-link" href="#">Best Sellers</a></li>';
    echo '<li class="nav-item ms-lg-3"><a class="btn btn-beauty" href="#">Shop Now</a></li>';
    echo '</ul>';
}

// Fallback footer nav
function impression_beauty_footer_fallback() {
    echo '<ul>';
    echo '<li><a href="#">Skin Care</a></li>';
    echo '<li><a href="#">Makeup</a></li>';
    echo '<li><a href="#">Beauty Care</a></li>';
    echo '<li><a href="#">Best Sellers</a></li>';
    echo '</ul>';
}


// ──────────────────────────────────────────────
// Increase Maximum Upload Size to 256 MB
// ──────────────────────────────────────────────
add_filter( 'upload_size_limit', function() {
    return 256 * MB_IN_BYTES;
} );


add_action('init', 'register_my_acf_blocks');
function register_my_acf_blocks()
{
    register_block_type(__DIR__ . '/blocks/about-hero');
}


// ──────────────────────────────────────────────
// Force the navbar's "scrolled" (solid) look on pages whose
// hero background clashes with the transparent logo/nav.
// ──────────────────────────────────────────────
add_filter( 'body_class', function( $classes ) {
    if ( is_page_template( 'template-contact-page.php' ) ) {
        $classes[] = 'force-nav-scrolled';
    }
    return $classes;
} );

require get_template_directory() . '/inc/acf-contact-us.php';
require get_template_directory() . '/inc/acf-faq.php';
require get_template_directory() . '/inc/acf-service.php';
require get_template_directory() . '/inc/acf-home.php';
require get_template_directory() . '/inc/acf-about.php';
require get_template_directory() . '/inc/acf-promotion.php';
require get_template_directory() . '/inc/acf-footer.php';
require get_template_directory() . '/inc/contact-form.php';


// ──────────────────────────────────────────────
// Minimal line icons for info cards (Treatment Page).
// Paths adapted from Lucide icons (ISC licence).
// ──────────────────────────────────────────────
function impression_line_icon( $name ) {
    $paths = [
        'leaf'     => '<path d="M12.67 19a2 2 0 0 0 1.42-.59l6.15-6.17a6 6 0 0 0-8.49-8.49L5.59 9.91A2 2 0 0 0 5 11.33V18a1 1 0 0 0 1 1z"/><path d="M16 8 2 22"/><path d="M17.5 15H9"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"/>',
        'sparkle'  => '<path d="M9.94 15.5A2 2 0 0 0 8.5 14.06l-6.14-1.58a.5.5 0 0 1 0-.96L8.5 9.94A2 2 0 0 0 9.94 8.5l1.58-6.14a.5.5 0 0 1 .96 0l1.58 6.14a2 2 0 0 0 1.44 1.44l6.14 1.58a.5.5 0 0 1 0 .96l-6.14 1.58a2 2 0 0 0-1.44 1.44l-1.58 6.14a.5.5 0 0 1-.96 0z"/><path d="M20 3v4M22 5h-4"/>',
        'shield'   => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        'timer'    => '<path d="M10 2h4M12 14l3-3"/><circle cx="12" cy="14" r="8"/>',
        'sun'      => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
        'face'     => '<circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><path d="M9 9h.01M15 9h.01"/>',
        'hand'     => '<path d="M18 11V6a2 2 0 0 0-4 0"/><path d="M14 10V4a2 2 0 0 0-4 0v2"/><path d="M10 10.5V6a2 2 0 0 0-4 0v8"/><path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15"/>',
        'eye'      => '<path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0"/><circle cx="12" cy="12" r="3"/>',
    ];
    if ( empty( $paths[ $name ] ) ) {
        return '';
    }
    return '<svg class="line-icon" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}


// ──────────────────────────────────────────────
// Home page "Discover Care →" text link.
// $context is read out by screen readers, since many links share the same text.
// ──────────────────────────────────────────────
function impression_home_link( $link, $context = '' ) {
    if ( empty( $link['url'] ) ) {
        return;
    }
    printf(
        '<a class="home-link" href="%s"%s>%s%s <span aria-hidden="true">&rarr;</span></a>',
        esc_url( $link['url'] ),
        empty( $link['target'] ) ? '' : ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"',
        esc_html( $link['title'] ),
        $context ? '<span class="visually-hidden">: ' . esc_html( $context ) . '</span>' : ''
    );
}
