<?php
/*
 * Template Name: Treatment Page
 * Template Post Type: page
 *
 * A single treatment, shown as a sub-page of its category (e.g. Face Care › Meso Therapy).
 * Set the category page as this page's Parent. Uses the same fields as the Service Page.
 */
get_header();
?>

<?php while (have_posts()) : the_post(); ?>

<?php
$hero_subtitle = get_field('service_hero_subtitle');
$hero_image    = get_field('service_hero_image');
$intro_heading = get_field('service_intro_heading');
$intro_p1      = get_field('service_intro_paragraph_1');
$intro_p2      = get_field('service_intro_paragraph_2');
$sections      = get_field('service_sections');

// The category page this treatment belongs to, and the other treatments in it.
$parent_id = wp_get_post_parent_id(get_the_ID());
$siblings  = $parent_id ? get_pages([
    'parent'      => $parent_id,
    'sort_column' => 'menu_order,ID',
]) : [];

$prev = $next = null;
foreach ($siblings as $i => $sibling) {
    if ($sibling->ID === get_the_ID()) {
        $prev = $siblings[$i - 1] ?? null;
        $next = $siblings[$i + 1] ?? null;
    }
}

$img_url = function ($img) {
    if (is_array($img)) {
        return $img['url'] ?? '';
    }
    return $img ? $img : '';
};
?>

    <!-- ═══════════════════════════════════════════
         1. HERO + BREADCRUMB
    ═══════════════════════════════════════════ -->
    <section class="service-hero treatment-hero">
        <div class="container position-relative">

            <nav class="treatment-breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <?php if ($parent_id) : ?>
                    <span>&rsaquo;</span>
                    <a href="<?php echo esc_url(get_permalink($parent_id)); ?>"><?php echo esc_html(get_the_title($parent_id)); ?></a>
                <?php endif; ?>
                <span>&rsaquo;</span>
                <span aria-current="page"><?php the_title(); ?></span>
            </nav>

            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <?php if ($intro_heading) : ?>
                        <span class="badge-beauty d-inline-block"><?php echo esc_html($intro_heading); ?></span>
                    <?php endif; ?>
                    <h1 class="service-hero-title"><?php the_title(); ?></h1>
                    <?php if ($hero_subtitle) : ?>
                        <p class="service-hero-sub"><?php echo esc_html($hero_subtitle); ?></p>
                    <?php endif; ?>
                    <div class="d-flex gap-3 flex-wrap mt-4">
                        <a href="#consultation" class="btn btn-beauty">Book This Treatment</a>
                        <?php if ($parent_id) : ?>
                            <a href="<?php echo esc_url(get_permalink($parent_id)); ?>" class="btn btn-outline-dark rounded-pill px-4 py-2">
                                &larr; All <?php echo esc_html(get_the_title($parent_id)); ?> Treatments
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-5">
                    <?php if ($img_url($hero_image)) : ?>
                        <img src="<?php echo esc_url($img_url($hero_image)); ?>"
                            alt="<?php the_title_attribute(); ?>"
                            class="service-hero-img">
                    <?php elseif (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['class' => 'service-hero-img']); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>


    <!-- ═══════════════════════════════════════════
         2. CONTENT + SIDEBAR
    ═══════════════════════════════════════════ -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5">

                <div class="col-lg-8">

                    <?php if ($intro_p1 || $intro_p2) : ?>
                        <div class="treatment-block page-content">
                            <?php if ($intro_p1) : ?>
                                <?php echo wpautop(esc_html($intro_p1)); ?>
                            <?php endif; ?>
                            <?php if ($intro_p2) : ?>
                                <?php echo wp_kses_post($intro_p2); ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php foreach ((array) $sections as $section) :
                        $s_heading = $section['heading'] ?? '';
                        $s_body    = $section['body'] ?? '';
                        $s_items   = $section['items'] ?? [];
                        if (!$s_heading && !$s_body && !$s_items) {
                            continue;
                        }
                        ?>
                        <div class="treatment-block">
                            <?php if ($s_heading) : ?>
                                <h2 class="treatment-block-title"><?php echo esc_html($s_heading); ?></h2>
                            <?php endif; ?>
                            <?php if ($s_body) : ?>
                                <div class="page-content"><?php echo wp_kses_post($s_body); ?></div>
                            <?php endif; ?>
                            <?php if ($s_items) :
                                // Card style follows the content: photos, icons, or plain text.
                                $has_photos = (bool) array_filter(array_column($s_items, 'image'));
                                $has_icons  = (bool) array_filter(array_column($s_items, 'icon'));
                                ?>
                                <div class="row g-3">
                                    <?php foreach ($s_items as $item) : ?>
                                        <?php if ($has_photos) : ?>
                                            <div class="col-6 col-md-4">
                                                <figure class="treatment-photo-card">
                                                    <?php if ($img_url($item['image'] ?? '')) : ?>
                                                        <img src="<?php echo esc_url($img_url($item['image'])); ?>" alt="<?php echo esc_attr($item['title'] ?? ''); ?>">
                                                    <?php endif; ?>
                                                    <figcaption><?php echo esc_html($item['title'] ?? ''); ?></figcaption>
                                                </figure>
                                            </div>
                                        <?php elseif ($has_icons) : ?>
                                            <div class="col-md-6 col-xl-4">
                                                <div class="treatment-icon-card">
                                                    <?php echo impression_line_icon($item['icon'] ?? ''); ?>
                                                    <h5><?php echo esc_html($item['title'] ?? ''); ?></h5>
                                                    <p><?php echo esc_html($item['text'] ?? ''); ?></p>
                                                </div>
                                            </div>
                                        <?php else : ?>
                                            <div class="col-md-6">
                                                <div class="treatment-card">
                                                    <h5><?php echo esc_html($item['title'] ?? ''); ?></h5>
                                                    <p><?php echo esc_html($item['text'] ?? ''); ?></p>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($section['note'])) : ?>
                                <p class="service-section-note"><?php echo esc_html($section['note']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($prev || $next) : ?>
                        <div class="treatment-prev-next">
                            <?php if ($prev) : ?>
                                <a href="<?php echo esc_url(get_permalink($prev)); ?>" class="prev">
                                    <small>&larr; Previous</small>
                                    <?php echo esc_html($prev->post_title); ?>
                                </a>
                            <?php endif; ?>
                            <?php if ($next) : ?>
                                <a href="<?php echo esc_url(get_permalink($next)); ?>" class="next">
                                    <small>Next &rarr;</small>
                                    <?php echo esc_html($next->post_title); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                </div>

                <div class="col-lg-4">
                    <aside class="treatment-sidebar">

                        <?php if ($siblings) : ?>
                            <div class="treatment-side-box">
                                <h6 class="treatment-side-title">
                                    <a href="<?php echo esc_url(get_permalink($parent_id)); ?>"><?php echo esc_html(get_the_title($parent_id)); ?> Treatments</a>
                                </h6>
                                <ul class="treatment-nav-list">
                                    <?php foreach ($siblings as $sibling) : ?>
                                        <li>
                                            <a href="<?php echo esc_url(get_permalink($sibling)); ?>"
                                                <?php echo $sibling->ID === get_the_ID() ? 'class="active" aria-current="page"' : ''; ?>>
                                                <?php echo esc_html($sibling->post_title); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <a href="#consultation" class="btn btn-beauty w-100 mt-3">Book This Treatment</a>
                            </div>
                        <?php endif; ?>

                    </aside>
                </div>

            </div>
        </div>
    </section>


    <!-- ═══════════════════════════════════════════
         3. FREE CONSULTATION CTA
    ═══════════════════════════════════════════ -->
    <?php get_template_part('template-parts/service/consultation'); ?>

<?php endwhile; ?>

<?php get_footer(); ?>
