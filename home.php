<?php
get_header();
?>
<main id="ss-main-content" class="ss-section">
    <div class="ss-container">
        <span class="ss-kicker">SMARTSITE / INSIGHTS</span>
        <h1>IT & Technology Blog</h1>
        <p class="ss-body">Practical insights, guides and updates on IT infrastructure, cloud, cybersecurity and open-source technology.</p>

        <div class="ss-post-grid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article class="ss-post-card">
                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium_large'); ?>
                            <?php endif; ?>
                            <h2><?php the_title(); ?></h2>
                        </a>
                        <p><?php echo esc_html(get_the_excerpt()); ?></p>
                        <a href="<?php the_permalink(); ?>">Read article ↗</a>
                    </article>
                <?php endwhile; ?>

                <?php the_posts_pagination(); ?>

            <?php else : ?>
                <p>No posts found.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>
