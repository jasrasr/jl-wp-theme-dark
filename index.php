<?php
/**
 * Main index template.
 */

get_header();

$is_home_view = is_home() || is_front_page();
?>

<?php if ($is_home_view) : ?>
    <?php $compact_home = 'compact' === jl_theme_sanitize_home_layout(get_theme_mod('jl_home_layout', 'original')); ?>
    <section class="jl-hero<?php echo $compact_home ? ' jl-hero--compact' : ''; ?>">
        <div class="jl-container">
            <div class="jl-identity-grid">
                <div class="jl-hero-card">
                    <p class="jl-kicker"><?php echo esc_html(jl_theme_copy('hero_label')); ?></p>
                    <h1><?php echo esc_html(jl_theme_copy('hero_title')); ?></h1>
                    <p><?php bloginfo('description'); ?></p>
                    <p class="jl-hero-subline"><?php echo esc_html(jl_theme_copy('hero_intro')); ?></p>

                    <?php if (!$compact_home) : ?>
                        <?php get_template_part('template-parts/home-personal-note'); ?>
                    <?php endif; ?>
                </div>

                <?php if ($compact_home) : ?>
                    <?php get_search_form(); ?>
                <?php else : ?>
                    <?php get_template_part('template-parts/home-command-center', null, ['show_search' => true]); ?>
                <?php endif; ?>
            </div>

            <?php if (!$compact_home) : ?>
                <?php get_template_part('template-parts/home-topics'); ?>
            <?php endif; ?>
        </div>
    </section>

    <main class="jl-main<?php echo $compact_home ? ' jl-main--compact' : ''; ?>">
        <div class="jl-container">
            <div class="jl-section-heading"><h2><?php echo esc_html(jl_theme_copy('feed_title')); ?></h2><p><?php echo esc_html(jl_theme_copy('feed_intro')); ?></p></div>

            <div class="jl-home-bottom">
                <section class="jl-home-feed">
                    <?php if (have_posts()) : ?>
                        <?php while (have_posts()) : the_post(); ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('jl-home-note'); ?>>
                                <?php if (has_post_thumbnail()) : ?>
                                    <a class="jl-note-media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                                        <?php the_post_thumbnail('medium_large'); ?>
                                    </a>
                                <?php else : ?>
                                    <div class="jl-note-date"><strong><?php echo esc_html(get_the_date('d')); ?></strong><?php echo esc_html(get_the_date('M Y')); ?></div>
                                <?php endif; ?>
                                <div>
                                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
                                    <div class="jl-meta"><?php the_category(', '); ?><?php if (has_tag()) : ?><span> / </span><?php the_tags('', ', ', ''); ?><?php endif; ?></div>
                                </div>
                            </article>
                        <?php endwhile; ?>
                        <div class="jl-pagination"><?php the_posts_pagination(); ?></div>
                    <?php else : ?>
                        <article class="jl-content-card"><h2><?php esc_html_e('Nothing found', 'jl-wp-theme-dark'); ?></h2><p><?php esc_html_e('No posts matched this request.', 'jl-wp-theme-dark'); ?></p></article>
                    <?php endif; ?>
                </section>

                <aside class="jl-project-console">
                    <h2>Project Console</h2>
                    <p><span class="ok">OK</span> Helpful tech notes loaded</p>
                    <p><span class="ok">OK</span> PowerShell lane active</p>
                    <p><span class="ok">OK</span> GitHub project mode enabled</p>
                    <p><span class="ok">OK</span> AI playground online</p>
                    <p><span class="warn">NOTE</span> Comic Sans contained to safe levels</p>
                    <p>&gt; Blog engine: WordPress<br />&gt; Public vibe: Jason<br />&gt; Generic theme smell: reduced</p>
                </aside>
            </div>

            <?php if ($compact_home) : ?>
                <?php get_template_part('template-parts/home-topics'); ?>
                <div class="jl-identity-grid">
                    <div class="jl-hero-card">
                        <?php get_template_part('template-parts/home-personal-note'); ?>
                    </div>
                    <?php get_template_part('template-parts/home-command-center'); ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
<?php else : ?>
    <main class="jl-main">
        <div class="jl-container jl-layout">
            <section class="jl-post-list">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?><?php get_template_part('template-parts/content', 'card'); ?><?php endwhile; ?>
                    <div class="jl-pagination"><?php the_posts_pagination(); ?></div>
                <?php else : ?>
                    <article class="jl-content-card"><h1><?php esc_html_e('Nothing found', 'jl-wp-theme-dark'); ?></h1><p><?php esc_html_e('No posts matched this request.', 'jl-wp-theme-dark'); ?></p></article>
                <?php endif; ?>
            </section>
            <?php get_sidebar(); ?>
        </div>
    </main>
<?php endif; ?>

<?php get_footer();
