<?php
/**
 * Footer template.
 */
?>
<footer class="jl-site-footer">
    <div class="jl-container jl-footer-inner">
        <div>
            &copy; <?php echo esc_html(date_i18n('Y')); ?> <?php echo esc_html(jl_theme_copy('footer_credit')); ?>
        </div>

        <?php if (!is_customize_preview()) : ?>
            <div hidden id="jl-palette-control">
                <label for="jl-visitor-palette"><?php esc_html_e('Appearance', 'jl-wp-theme-dark'); ?></label>
                <select id="jl-visitor-palette">
                    <option value="site"><?php esc_html_e('Site default', 'jl-wp-theme-dark'); ?></option>
                    <?php foreach (jl_theme_palettes() as $key => $label) : ?>
                        <option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <nav aria-label="<?php esc_attr_e('Footer menu', 'jl-wp-theme-dark'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container'      => false,
                'fallback_cb'    => false,
                'depth'          => 1,
            ]);
            ?>
        </nav>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
