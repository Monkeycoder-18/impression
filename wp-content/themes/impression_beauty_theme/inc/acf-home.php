<?php

// Field keys and names below match the field groups that used to live in the
// database (template-frontpage-hero, template-our-service, template-trend,
// template-testimonials), so content saved before the move still loads.
add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( [
        'key'    => 'group_home',
        'title'  => 'Home Page',
        'fields' => [

            // ── Hero ──────────────────────────────
            [
                'key'          => 'field_home_hero_tab',
                'label'        => 'Hero',
                'name'         => '',
                'type'         => 'tab',
                'instructions' => 'The banner at the top of the home page.',
            ],
            [
                'key'          => 'field_6a466ba7a1990',
                'label'        => 'Heading',
                'name'         => 'header-hero-header',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 1,
            ],
            [
                'key'          => 'field_6a46769228abe',
                'label'        => 'Intro text',
                'name'         => 'header-hero-content',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 1,
            ],
            [
                'key'   => 'field_home_hero_image',
                'label' => 'Photo',
                'name'  => 'home_hero_image',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'The first photo in the slider.',
            ],
            [
                'key'          => 'field_6a467d7fb10b0',
                'label'        => 'More slider photos',
                'name'         => 'hero-repeater-image',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Add an image',
                'sub_fields'   => [
                    [
                        'key'           => 'field_6a467d9fb10b1',
                        'label'         => 'Image',
                        'name'          => 'hero-slider-images',
                        'type'          => 'image',
                        'return_format' => 'url',
                        'preview_size'  => 'medium',
                    ],
                ],
            ],
            [
                'key'   => 'field_home_hero_link_1',
                'label' => 'First link',
                'name'  => 'home_hero_link_1',
                'type'  => 'link',
            ],
            [
                'key'   => 'field_home_hero_link_2',
                'label' => 'Second link',
                'name'  => 'home_hero_link_2',
                'type'  => 'link',
            ],

            // ── Our philosophy ──
            [
                'key'   => 'field_home_philosophy_tab',
                'label' => 'Our philosophy',
                'name'  => '',
                'type'  => 'tab',
                'instructions' => 'Photo and text below the banner.',
            ],
            [
                'key'   => 'field_home_philosophy_eyebrow',
                'label' => 'Small label',
                'name'  => 'home_philosophy_eyebrow',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_philosophy_heading',
                'label' => 'Heading',
                'name'  => 'home_philosophy_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_philosophy_text',
                'label' => 'Text',
                'name'  => 'home_philosophy_text',
                'type'  => 'wysiwyg',
                'tabs'         => 'visual',
                'toolbar'      => 'basic',
                'media_upload' => 0,
            ],
            [
                'key'   => 'field_home_philosophy_image',
                'label' => 'Photo',
                'name'  => 'home_philosophy_image',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],
            [
                'key'   => 'field_home_philosophy_link',
                'label' => 'Link',
                'name'  => 'home_philosophy_link',
                'type'  => 'link',
            ],

            // ── Services ──────────────────────────
            [
                'key'          => 'field_home_services_tab',
                'label'        => 'Explore our care',
                'name'         => '',
                'type'         => 'tab',
                'instructions' => 'The care category cards.',
            ],
            [
                'key'   => 'field_home_services_heading',
                'label' => 'Heading',
                'name'  => 'home_services_heading',
                'type'  => 'text',
            ],
            [
                'key'          => 'field_home_services_intro',
                'label'        => 'Intro text',
                'name'         => 'home_services_intro',
                'type'         => 'wysiwyg',
                'tabs'         => 'visual',
                'toolbar'      => 'basic',
                'media_upload' => 0,
            ],
            [
                'key'          => 'field_6a4687e4f3581',
                'label'        => 'Services',
                'name'         => 'services-repeater',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add a service',
                'sub_fields'   => [
                    [
                        'key'   => 'field_6a4688553f871',
                        'label' => 'Title',
                        'name'  => 'service-title',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_home_service_tagline',
                        'label' => 'Tagline',
                        'name'  => 'service-tagline',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_6a46883c3f870',
                        'label' => 'Description',
                        'name'  => 'service-description',
                        'type'  => 'textarea',
                    ],
                    [
                        'key'           => 'field_6a4688293f86f',
                        'label'         => 'Image',
                        'name'          => 'service-image',
                        'type'          => 'image',
                        'return_format' => 'url',
                        'preview_size'  => 'medium',
                    ],
                    [
                        'key'   => 'field_6a468a6b0ddf5',
                        'label' => 'Link',
                        'name'  => 'service-link',
                        'type'  => 'page_link',
                    ],
                ],
            ],

            // ── Skin longevity ──
            [
                'key'   => 'field_home_longevity_tab',
                'label' => 'Skin longevity',
                'name'  => '',
                'type'  => 'tab',
                'instructions' => 'Restore, Balance, Flourish.',
            ],
            [
                'key'   => 'field_home_longevity_heading',
                'label' => 'Heading',
                'name'  => 'home_longevity_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_longevity_intro',
                'label' => 'Intro text',
                'name'  => 'home_longevity_intro',
                'type'  => 'textarea',
                'rows'  => 2,
            ],
            [
                'key'          => 'field_home_longevity_items',
                'label'        => 'Columns',
                'name'         => 'home_longevity_items',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add a column',
                'sub_fields'   => [
                    [
                        'key'   => 'field_home_longevity_items_title',
                        'label' => 'Title',
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_home_longevity_items_text',
                        'label' => 'Text',
                        'name'  => 'text',
                        'type'  => 'textarea',
                        'rows'  => 2,
                    ],
                ],
            ],

            // ── Featured experiences ──
            [
                'key'   => 'field_home_featured_tab',
                'label' => 'Featured experiences',
                'name'  => '',
                'type'  => 'tab',
                'instructions' => 'Highlighted treatments. The first one is shown as the large card.',
            ],
            [
                'key'   => 'field_home_featured_heading',
                'label' => 'Heading',
                'name'  => 'home_featured_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_featured_intro',
                'label' => 'Intro text',
                'name'  => 'home_featured_intro',
                'type'  => 'textarea',
                'rows'  => 2,
            ],
            [
                'key'          => 'field_home_featured_items',
                'label'        => 'Treatments',
                'name'         => 'home_featured_items',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add a treatment',
                'sub_fields'   => [
                    [
                        'key'   => 'field_home_featured_items_image',
                        'label' => 'Photo',
                        'name'  => 'image',
                        'type'  => 'image',
                        'return_format' => 'array',
                        'preview_size'  => 'medium',
                    ],
                    [
                        'key'   => 'field_home_featured_items_title',
                        'label' => 'Title',
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_home_featured_items_text',
                        'label' => 'Text',
                        'name'  => 'text',
                        'type'  => 'textarea',
                        'rows'  => 2,
                    ],
                    [
                        'key'   => 'field_home_featured_items_link',
                        'label' => 'Link',
                        'name'  => 'link',
                        'type'  => 'link',
                    ],
                ],
            ],

            // ── Care you can trust ──
            [
                'key'   => 'field_home_trust_tab',
                'label' => 'Care you can trust',
                'name'  => '',
                'type'  => 'tab',
                'instructions' => 'Short reasons to choose Impression.',
            ],
            [
                'key'   => 'field_home_trust_heading',
                'label' => 'Heading',
                'name'  => 'home_trust_heading',
                'type'  => 'text',
            ],
            [
                'key'          => 'field_home_trust_items',
                'label'        => 'Columns',
                'name'         => 'home_trust_items',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add a column',
                'sub_fields'   => [
                    [
                        'key'   => 'field_home_trust_items_icon',
                        'label' => 'Icon',
                        'name'  => 'icon',
                        'type'  => 'select',
                        'allow_null' => 1,
                        'choices'    => [
                            'calendar' => 'Calendar',
                            'leaf'     => 'Leaf',
                            'shield'   => 'Shield',
                            'sparkle'  => 'Sparkle',
                            'timer'    => 'Timer',
                            'sun'      => 'Sun',
                        ],
                    ],
                    [
                        'key'   => 'field_home_trust_items_title',
                        'label' => 'Title',
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_home_trust_items_text',
                        'label' => 'Text',
                        'name'  => 'text',
                        'type'  => 'textarea',
                        'rows'  => 2,
                    ],
                ],
            ],

            // ── The Care Guide ──
            [
                'key'   => 'field_home_guide_tab',
                'label' => 'The Care Guide',
                'name'  => '',
                'type'  => 'tab',
                'instructions' => 'Links to questions in The Care Guide.',
            ],
            [
                'key'   => 'field_home_guide_heading',
                'label' => 'Heading',
                'name'  => 'home_guide_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_guide_intro',
                'label' => 'Intro text',
                'name'  => 'home_guide_intro',
                'type'  => 'textarea',
                'rows'  => 2,
            ],
            [
                'key'          => 'field_home_guide_items',
                'label'        => 'Cards',
                'name'         => 'home_guide_items',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add a card',
                'sub_fields'   => [
                    [
                        'key'   => 'field_home_guide_items_image',
                        'label' => 'Image',
                        'name'  => 'image',
                        'type'  => 'image',
                        'return_format' => 'array',
                        'preview_size'  => 'medium',
                    ],
                    [
                        'key'   => 'field_home_guide_items_title',
                        'label' => 'Title',
                        'name'  => 'title',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_home_guide_items_text',
                        'label' => 'Text',
                        'name'  => 'text',
                        'type'  => 'textarea',
                        'rows'  => 2,
                    ],
                    [
                        'key'   => 'field_home_guide_items_link',
                        'label' => 'Link',
                        'name'  => 'link',
                        'type'  => 'link',
                    ],
                ],
            ],

            // ── Visit us ──
            [
                'key'   => 'field_home_visit_tab',
                'label' => 'Visit us',
                'name'  => '',
                'type'  => 'tab',
                'instructions' => 'The box at the bottom of the page.',
            ],
            [
                'key'   => 'field_home_visit_heading',
                'label' => 'Heading',
                'name'  => 'home_visit_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_visit_text',
                'label' => 'Text',
                'name'  => 'home_visit_text',
                'type'  => 'wysiwyg',
                'tabs'         => 'visual',
                'toolbar'      => 'basic',
                'media_upload' => 0,
            ],
            [
                'key'   => 'field_home_visit_image',
                'label' => 'Photo',
                'name'  => 'home_visit_image',
                'type'  => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
            ],
            [
                'key'   => 'field_home_visit_link_1',
                'label' => 'First link',
                'name'  => 'home_visit_link_1',
                'type'  => 'link',
            ],
            [
                'key'   => 'field_home_visit_link_2',
                'label' => 'Second link',
                'name'  => 'home_visit_link_2',
                'type'  => 'link',
            ],

            // ── Promotion ─────────────────────────
            [
                'key'          => 'field_home_trend_tab',
                'label'        => 'Promotion',
                'name'         => '',
                'type'         => 'tab',
                'instructions' => 'The bundle deals / promotion box. Not shown on the current home page.',
            ],
            [
                'key'           => 'field_6a8e7a6a81d08',
                'label'         => 'Image',
                'name'          => 'trend_image',
                'type'          => 'image',
                'return_format' => 'url',
                'preview_size'  => 'medium',
            ],
            [
                'key'          => 'field_6a8e7a8181d09',
                'label'        => 'Content',
                'name'         => 'trend_content',
                'type'         => 'wysiwyg',
                'tabs'         => 'all',
                'toolbar'      => 'full',
                'media_upload' => 1,
            ],

            // ── Latest updates ────────────────────
            [
                'key'          => 'field_home_news_tab',
                'label'        => 'Latest updates',
                'name'         => '',
                'type'         => 'tab',
                'instructions' => 'The heading above the latest blog posts. The posts themselves come from Posts. Not shown on the current home page.',
            ],
            [
                'key'   => 'field_home_news_heading',
                'label' => 'Heading',
                'name'  => 'home_news_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_news_intro',
                'label' => 'Intro text',
                'name'  => 'home_news_intro',
                'type'  => 'textarea',
                'rows'  => 2,
            ],

            // ── Testimonials ──────────────────────
            [
                'key'          => 'field_home_testimonials_tab',
                'label'        => 'Testimonials',
                'name'         => '',
                'type'         => 'tab',
                'instructions' => 'Customer quotes.',
            ],
            [
                'key'   => 'field_home_testimonials_heading',
                'label' => 'Heading',
                'name'  => 'home_testimonials_heading',
                'type'  => 'text',
            ],
            [
                'key'          => 'field_home_testimonials_intro',
                'label'        => 'Intro text',
                'name'         => 'home_testimonials_intro',
                'type'         => 'textarea',
                'rows'         => 2,
                'new_lines'    => 'br',
            ],
            [
                'key'          => 'field_6a468ce595f0f',
                'label'        => 'Testimonials',
                'name'         => 'testimonials-repeater',
                'type'         => 'repeater',
                'layout'       => 'block',
                'button_label' => 'Add a testimonial',
                'sub_fields'   => [
                    [
                        'key'   => 'field_6a468d0c95f10',
                        'label' => 'Name',
                        'name'  => 'testimonial-name',
                        'type'  => 'text',
                    ],
                    [
                        'key'   => 'field_6a468d1b95f11',
                        'label' => 'Quote',
                        'name'  => 'testimonial-quote',
                        'type'  => 'text',
                    ],
                    [
                        'key'           => 'field_6a468d2695f12',
                        'label'         => 'Photo',
                        'name'          => 'testimonial-photo',
                        'type'          => 'image',
                        'return_format' => 'url',
                        'preview_size'  => 'thumbnail',
                    ],
                ],
            ],

            // ── Google reviews ────────────────────
            [
                'key'          => 'field_home_reviews_tab',
                'label'        => 'Google reviews',
                'name'         => '',
                'type'         => 'tab',
                'instructions' => 'The heading above the Google reviews. Also used on the service pages. The reviews come from the Trustindex plugin.',
            ],
            [
                'key'   => 'field_home_reviews_eyebrow',
                'label' => 'Small label',
                'name'  => 'home_reviews_eyebrow',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_reviews_heading',
                'label' => 'Heading',
                'name'  => 'home_reviews_heading',
                'type'  => 'text',
            ],
            [
                'key'   => 'field_home_reviews_intro',
                'label' => 'Intro text',
                'name'  => 'home_reviews_intro',
                'type'  => 'textarea',
                'rows'  => 2,
            ],
        ],
        'location' => [
            [
                [
                    'param'    => 'page_type',
                    'operator' => '==',
                    'value'    => 'front_page',
                ],
            ],
        ],
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ] );
} );
