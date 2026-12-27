<?php
/**
 * One "Details" section of the Service Page: text (+ photo beside it),
 * before/after photos, cards and an optional small note below the cards.
 *
 * $args['section'] = the section row, $args['index'] = its position (alternates the photo side).
 */
$section = $args['section'] ?? [];
$si      = $args['index'] ?? 0;

$img_url = function ($img) {
    if (is_array($img)) {
        return $img['url'] ?? '';
    }
    return $img ? $img : '';
};

$s_heading = $section['heading'] ?? '';
$s_body    = $section['body'] ?? '';
$s_image   = $section['image'] ?? null;
$s_gallery = $section['gallery'] ?? [];
$s_items   = $section['items'] ?? [];
$s_items_h = $section['items_heading'] ?? '';
$s_note    = $section['note'] ?? '';
?>
        <section class="py-5 service-section">
            <div class="container">

                <?php if ($s_image && ($s_heading || $s_body)) : ?>
                    <div class="trend-box">
                        <div class="row g-0 align-items-stretch<?php echo $si % 2 ? ' flex-lg-row-reverse' : ''; ?>">
                            <div class="col-lg-5">
                                <img src="<?php echo esc_url($img_url($s_image)); ?>"
                                    alt="<?php echo esc_attr(!empty($s_image['alt']) ? $s_image['alt'] : $s_heading); ?>"
                                    style="width:100%; height:100%; object-fit:cover; min-height:360px;">
                            </div>
                            <div class="col-lg-7">
                                <div class="trend-content">
                                    <?php if ($s_heading) : ?>
                                        <h2 class="mb-4"><?php echo esc_html($s_heading); ?></h2>
                                    <?php endif; ?>
                                    <div class="page-content"><?php echo wp_kses_post($s_body); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($s_heading || $s_body) : ?>
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <?php if ($s_heading) : ?>
                                <div class="section-title"><h2><?php echo esc_html($s_heading); ?></h2></div>
                            <?php endif; ?>
                            <?php if ($s_body) : ?>
                                <div class="page-content"><?php echo wp_kses_post($s_body); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($s_gallery) : ?>
                    <div class="row g-4 justify-content-center mt-1">
                        <?php foreach ($s_gallery as $photo) : ?>
                            <div class="col-6 col-md-4">
                                <figure class="service-gallery-item">
                                    <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($photo['alt'] ? $photo['alt'] : $photo['caption']); ?>">
                                    <?php if ($photo['caption']) : ?>
                                        <figcaption><?php echo esc_html($photo['caption']); ?></figcaption>
                                    <?php endif; ?>
                                </figure>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($s_items) : ?>
                    <?php if ($s_items_h) : ?>
                        <h3 class="service-items-heading"><?php echo esc_html($s_items_h); ?></h3>
                    <?php endif; ?>
                    <?php
                    // If any card has a photo, use the photo-card style for all of them.
                    $s_photo_cards = (bool) array_filter(array_column($s_items, 'image'));
                    // 2 or 4 cards sit two per row; other counts three per row.
                    $s_count = count($s_items);
                    $s_col   = ($s_count === 2 || $s_count === 4) ? 'col-md-6' : 'col-md-6 col-lg-4';
                    ?>
                    <div class="row g-4 mt-1">
                        <?php foreach ($s_items as $item) :
                            $i_img = $item['image'] ?? null;
                            ?>
                            <div class="<?php echo esc_attr($s_col); ?>">
                                <?php if ($s_photo_cards) : ?>
                                    <div class="feature-card h-100">
                                        <?php if ($i_img) : ?>
                                            <img src="<?php echo esc_url($img_url($i_img)); ?>" alt="<?php echo esc_attr($item['title'] ?? ''); ?>">
                                        <?php endif; ?>
                                        <div class="feature-card-body">
                                            <h5><?php echo esc_html($item['title'] ?? ''); ?></h5>
                                            <?php if (!empty($item['meta'])) : ?>
                                                <span class="treatment-duration"><?php echo esc_html($item['meta']); ?></span>
                                            <?php endif; ?>
                                            <p><?php echo esc_html($item['text'] ?? ''); ?></p>
                                            <?php if (!empty($item['link'])) : ?>
                                                <a href="<?php echo esc_url($item['link']); ?>" class="card-link-more">Discover Treatment &rarr;</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else : ?>
                                    <div class="treatment-card">
                                        <?php if (!empty($item['meta'])) : ?>
                                            <span class="treatment-duration"><?php echo esc_html($item['meta']); ?></span>
                                        <?php endif; ?>
                                        <h5><?php echo esc_html($item['title'] ?? ''); ?></h5>
                                        <p><?php echo esc_html($item['text'] ?? ''); ?></p>
                                        <?php if (!empty($item['link'])) : ?>
                                            <a href="<?php echo esc_url($item['link']); ?>" class="card-link-more">Discover Treatment &rarr;</a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($s_note) : ?>
                    <p class="service-section-note"><?php echo esc_html($s_note); ?></p>
                <?php endif; ?>

            </div>
        </section>
