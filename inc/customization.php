<?php
/** Theme-owned homepage, copy, and scoped typography settings. */

function jl_theme_home_layouts() {
    return [
        'original' => __('Original', 'jl-wp-theme-dark'),
        'compact' => __('Compact', 'jl-wp-theme-dark'),
    ];
}

function jl_theme_sanitize_home_layout($value) {
    return is_string($value) && isset(jl_theme_home_layouts()[$value]) ? $value : 'original';
}

function jl_theme_topic_cards() {
    return [
        'help' => [
            'icon' => '?',
            'title' => __('Helping Humans', 'jl-wp-theme-dark'),
            'description' => __('Plain-English tech help, practical fixes, and notes written for actual people.', 'jl-wp-theme-dark'),
        ],
        'powershell' => [
            'icon' => 'PS',
            'title' => __('PowerShell', 'jl-wp-theme-dark'),
            'description' => __('Scripts, admin shortcuts, automation patterns, and command-line sanity.', 'jl-wp-theme-dark'),
        ],
        'github' => [
            'icon' => 'GH',
            'title' => __('GitHub Builds', 'jl-wp-theme-dark'),
            'description' => __('Repo-backed tools, project writeups, changelogs, and deployment notes.', 'jl-wp-theme-dark'),
        ],
        'ai' => [
            'icon' => 'AI',
            'title' => __('Fun AI Projects', 'jl-wp-theme-dark'),
            'description' => __('Useful AI experiments, writing tools, automations, and digital tinkering.', 'jl-wp-theme-dark'),
        ],
    ];
}

function jl_theme_register_homepage_controls($manager) {
    $manager->add_section('jl_homepage', ['title' => __('Homepage', 'jl-wp-theme-dark')]);
    $manager->add_setting('jl_home_layout', [
        'default' => 'original',
        'sanitize_callback' => 'jl_theme_sanitize_home_layout',
    ]);
    $manager->add_control('jl_home_layout', [
        'section' => 'jl_homepage',
        'type' => 'select',
        'label' => __('Homepage layout', 'jl-wp-theme-dark'),
        'description' => __('Compact uses a smaller headline and puts Latest Notes just below the introduction.', 'jl-wp-theme-dark'),
        'choices' => jl_theme_home_layouts(),
    ]);

    $fields = [
        'title' => [
            'label' => __('%s title', 'jl-wp-theme-dark'),
            'type' => 'text',
            'sanitize' => 'sanitize_text_field',
        ],
        'description' => [
            'label' => __('%s description', 'jl-wp-theme-dark'),
            'type' => 'textarea',
            'sanitize' => 'sanitize_textarea_field',
        ],
        'url' => [
            'label' => __('%s destination URL', 'jl-wp-theme-dark'),
            'type' => 'text',
            'sanitize' => function ($value) {
                return esc_url_raw($value, ['http', 'https']);
            },
        ],
    ];
    foreach (jl_theme_topic_cards() as $card_key => $card) {
        foreach ($fields as $field_key => $field) {
            $id = 'jl_topic_' . $card_key . '_' . $field_key;
            $manager->add_setting($id, [
                'default' => $card[$field_key] ?? '',
                'sanitize_callback' => $field['sanitize'],
            ]);
            $manager->add_control($id, [
                'section' => 'jl_homepage',
                'type' => $field['type'],
                'label' => sprintf($field['label'], $card['title']),
                'description' => $field_key === 'url' ? __('Leave blank to display the card without a link.', 'jl-wp-theme-dark') : '',
            ]);
        }
    }
}
add_action('customize_register', 'jl_theme_register_homepage_controls');

function jl_theme_copy_fields() {
    return [
        'hero_label' => ['label' => __('Hero label', 'jl-wp-theme-dark'), 'default' => 'Jason Lamb .ME'],
        'hero_title' => ['label' => __('Hero title', 'jl-wp-theme-dark'), 'default' => 'Helping people with technology, one useful rabbit hole at a time.'],
        'hero_intro' => ['label' => __('Hero introduction', 'jl-wp-theme-dark'), 'default' => 'PowerShell notes, GitHub-backed projects, WordPress experiments, AI tinkering, and practical tech help without the corporate fog machine.'],
        'personal_note' => ['label' => __('Personal note', 'jl-wp-theme-dark'), 'default' => 'I like useful tech, weird little projects, readable scripts, and the occasional Comic Sans crime scene.'],
        'feed_title' => ['label' => __('Posts section title', 'jl-wp-theme-dark'), 'default' => 'Latest Notes'],
        'feed_intro' => ['label' => __('Posts section introduction', 'jl-wp-theme-dark'), 'default' => 'Recent posts from the lab. Less “corporate thought leadership,” more “here is the thing that worked.”'],
        'footer_credit' => ['label' => __('Copyright text after the year', 'jl-wp-theme-dark'), 'default' => 'JasonLamb.ME - All rights reserved.'],
    ];
}

function jl_theme_copy($key) {
    return get_theme_mod('jl_copy_' . $key, jl_theme_copy_fields()[$key]['default']);
}

function jl_theme_type_groups() {
    return [
        'article' => ['label' => __('Article and page paragraphs and lists', 'jl-wp-theme-dark'), 'selector' => '.jl-entry-content :is(p, li)'],
        'title' => ['label' => __('Hero and page titles', 'jl-wp-theme-dark'), 'selector' => ':is(.jl-hero h1, .jl-page-title)'],
        'nav' => ['label' => __('Primary navigation', 'jl-wp-theme-dark'), 'selector' => '.jl-nav a'],
        'footer' => ['label' => __('Footer', 'jl-wp-theme-dark'), 'selector' => '.jl-site-footer'],
    ];
}

function jl_theme_type_options() {
    return [
        'family' => [
            'sans' => [__('System sans serif', 'jl-wp-theme-dark'), 'system-ui, sans-serif'],
            'serif' => [__('Georgia / serif', 'jl-wp-theme-dark'), 'Georgia, serif'],
            'mono' => [__('Monospace', 'jl-wp-theme-dark'), 'var(--jl-font-type)'],
        ],
        'size' => [
            'compact' => [__('Compact', 'jl-wp-theme-dark'), '0.95rem'],
            'regular' => [__('Regular', 'jl-wp-theme-dark'), '1.05rem'],
            'large' => [__('Large', 'jl-wp-theme-dark'), '1.2rem'],
        ],
    ];
}

function jl_theme_register_component_controls($manager) {
    $manager->add_section('jl_typography', ['title' => __('Theme typography', 'jl-wp-theme-dark')]);
    $manager->add_section('jl_copy', ['title' => __('Homepage and footer text', 'jl-wp-theme-dark')]);

    foreach (jl_theme_copy_fields() as $key => $field) {
        $id = 'jl_copy_' . $key;
        $manager->add_setting($id, ['default' => $field['default'], 'sanitize_callback' => 'sanitize_text_field']);
        $manager->add_control($id, ['section' => 'jl_copy', 'type' => 'text', 'label' => $field['label']]);
    }

    foreach (jl_theme_type_groups() as $key => $group) {
        foreach (jl_theme_type_options() as $property => $options) {
            $id = 'jl_type_' . $key . '_' . $property;
            $choices = ['default' => __('Theme default', 'jl-wp-theme-dark')] + array_map(function ($option) {
                return $option[0];
            }, $options);
            $manager->add_setting($id, [
                'default' => 'default',
                'sanitize_callback' => function ($value) use ($choices) {
                    return is_string($value) && isset($choices[$value]) ? $value : 'default';
                },
            ]);
            $label = $property === 'family' ? __('%s font family', 'jl-wp-theme-dark') : __('%s font size', 'jl-wp-theme-dark');
            $manager->add_control($id, [
                'section' => 'jl_typography', 'type' => 'select', 'label' => sprintf($label, $group['label']), 'choices' => $choices,
            ]);
        }
    }
}
add_action('customize_register', 'jl_theme_register_component_controls');

function jl_theme_component_styles() {
    $css = '';
    $title_sizes = [
        'compact' => 'clamp(1.65rem, 4vw, 3rem)',
        'regular' => 'clamp(2rem, 5vw, 4rem)',
        'large' => 'clamp(2.25rem, 6vw, 5.5rem)',
    ];
    foreach (jl_theme_type_groups() as $key => $group) {
        $rules = '';
        foreach (jl_theme_type_options() as $property => $options) {
            $value = get_theme_mod('jl_type_' . $key . '_' . $property, 'default');
            if (is_string($value) && isset($options[$value])) {
                $css_value = $key === 'title' && $property === 'size' ? $title_sizes[$value] : $options[$value][1];
                $rules .= 'font-' . $property . ':' . $css_value . ';';
            }
        }
        if ($rules !== '') {
            $css .= 'body ' . $group['selector'] . '{' . $rules . '}';
        }
    }
    if ($css !== '') {
        wp_add_inline_style('jl-wp-theme-dark-mobile-polish', $css);
    }
}
add_action('wp_enqueue_scripts', 'jl_theme_component_styles', 20);
