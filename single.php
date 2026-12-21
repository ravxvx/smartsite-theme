<?php get_header(); ?>
<div class="ss-progress" aria-hidden="true"><span></span></div>
<main id="ss-main-content" class="ss-section ss-article-page">
<?php if (have_posts()) : while (have_posts()) : the_post();
    $words   = str_word_count(wp_strip_all_tags(get_the_content()));
    $minutes = max(1, (int) ceil($words / 200));
    $cats    = get_the_category();
?>
<article <?php post_class('ss-article'); ?>>
    <header class="ss-article-head ss-container">
        <div class="ss-article-meta">
            <?php if (!empty($cats)) : ?><a class="ss-pill" href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>"><?php echo esc_html($cats[0]->name); ?></a><?php endif; ?>
            <span><?php echo esc_html(get_the_date()); ?></span>
            <span aria-hidden="true">&middot;</span>
            <span><?php echo esc_html($minutes); ?> min read</span>
        </div>
        <h1><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?><p class="ss-article-lead"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
        <?php if (has_post_thumbnail()) : ?><div class="ss-article-hero"><?php the_post_thumbnail('large'); ?></div><?php endif; ?>
    </header>

    <div class="ss-container ss-article-layout">
        <div class="ss-prose"><?php the_content(); ?></div>
        <aside class="ss-toc" aria-label="Table of contents" hidden>
            <b>In this article</b>
            <ol></ol>
        </aside>
    </div>
</article>

<?php
$related = new WP_Query(array(
    'post_type'           => 'post',
    'posts_per_page'      => 3,
    'post__not_in'        => array(get_the_ID()),
    'category__in'        => wp_get_post_categories(get_the_ID()),
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
));
if ($related->have_posts()) : ?>
<section class="ss-container ss-related-posts">
    <span class="ss-kicker">KEEP READING</span>
    <h2>More from the SmartSite blog</h2>
    <div class="ss-post-grid">
    <?php while ($related->have_posts()) : $related->the_post(); ?>
        <article class="ss-post-card">
            <a href="<?php the_permalink(); ?>">
                <?php if (has_post_thumbnail()) the_post_thumbnail('medium_large'); ?>
                <h2><?php the_title(); ?></h2>
            </a>
            <a href="<?php the_permalink(); ?>">Read article &nearr;</a>
        </article>
    <?php endwhile; wp_reset_postdata(); ?>
    </div>
</section>
<?php endif; ?>
<?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
