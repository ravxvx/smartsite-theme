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

            <?php else : ?>
                <p>No posts found.</p>
            <?php endif; ?>
        </div>

        <?php
        the_posts_pagination(array(
            'mid_size'  => 1,
            'prev_text' => '<span aria-hidden="true">&larr;</span> Newer',
            'next_text' => 'Older <span aria-hidden="true">&rarr;</span>',
        ));
        ?>

        <section class="ss-blog-hosting" aria-labelledby="ss-blog-hosting-title">
            <span class="ss-kicker">SMARTSITE / MANAGED HOSTING</span>
            <h2 id="ss-blog-hosting-title">Open-source systems, hosted and maintained for you</h2>
            <p>We install, update, back up and monitor the tools covered in these articles, so your team can just use them.</p>
            <div class="ss-blog-hosting-grid">
                <a href="/product/openproject-managed-hosting/"><b>OpenProject</b><span>Projects &amp; roadmaps</span><em>from &euro;79/mo</em></a>
                <a href="/product/plane-managed-hosting/"><b>Plane</b><span>Modern task &amp; sprint tracking</span><em>from &euro;59/mo</em></a>
                <a href="/product/glpi-managed-hosting/"><b>GLPI</b><span>IT helpdesk &amp; inventory</span><em>from &euro;49/mo</em></a>
                <a href="/product/snipe-it-managed-hosting/"><b>Snipe-IT</b><span>IT asset tracking</span><em>from &euro;39/mo</em></a>
                <a href="/product/erpnext-managed-hosting/"><b>ERPNext</b><span>Sales, stock &amp; accounts</span><em>from &euro;129/mo</em></a>
            </div>
            <a class="ss-button ss-button-primary" href="/hosting-maintenance-plans/">See all hosting plans <span aria-hidden="true">&rarr;</span></a>
        </section>
    </div>
</main>
<?php get_footer(); ?>
