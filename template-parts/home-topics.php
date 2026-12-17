<?php
/** Topic cards and personality panel for the homepage. */
?>
<div class="jl-lane-grid" aria-label="<?php esc_attr_e('Content lanes', 'jl-wp-theme-dark'); ?>">
    <?php foreach (jl_theme_topic_cards() as $key => $card) : ?>
        <?php
        $setting_prefix = 'jl_topic_' . $key . '_';
        $title = get_theme_mod($setting_prefix . 'title', $card['title']);
        $title = $title === '' ? $card['title'] : $title;
        $description = get_theme_mod($setting_prefix . 'description', $card['description']);
        $url = esc_url(get_theme_mod($setting_prefix . 'url', ''), ['http', 'https']);
        ?>
        <section class="jl-lane-card feature-<?php echo esc_attr($key); ?>">
            <div class="jl-lane-icon" aria-hidden="true"><?php echo esc_html($card['icon']); ?></div>
            <h2>
                <?php if ($url !== '') : ?>
                    <a href="<?php echo $url; ?>"><?php echo esc_html($title); ?></a>
                <?php else : ?>
                    <?php echo esc_html($title); ?>
                <?php endif; ?>
            </h2>
            <?php if ($description !== '') : ?>
                <p><?php echo esc_html($description); ?></p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</div>

<section class="jl-personality-card">
    <h2>What this site is supposed to feel like</h2>
    <div class="jl-personality-grid">
        <div class="jl-personality-item"><strong>Helpful</strong><span>Technology explained like someone actually wants you to succeed.</span></div>
        <div class="jl-personality-item"><strong>Technical</strong><span>PowerShell, GitHub, WordPress, and experiments with enough detail to be useful.</span></div>
        <div class="jl-personality-item"><strong>Personal</strong><span>A little typewriter, a little terminal, and just enough Comic Sans to annoy the design police.</span></div>
    </div>
</section>
