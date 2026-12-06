<footer class="ss-footer">
<section class="ss-newsletter" aria-labelledby="ss-newsletter-title">
  <div class="ss-container ss-newsletter-inner">
    <div class="ss-newsletter-copy">
      <span class="ss-kicker">SMARTSITE INSIGHTS</span>
      <h2 id="ss-newsletter-title">Stay ahead with smarter IT.</h2>
      <p>Get occasional practical tips, open-source updates and useful technology insights from SmartSite.</p>
      <small>Useful updates only. Unsubscribe whenever you like.</small>
    </div>
    <div class="ss-newsletter-form ss-fluent-form-wrap">
      <?php echo do_shortcode('[fluentform id="2"]'); ?>
    </div>
  </div>
</section>
<div class="ss-container ss-footer-grid">
<div><?php if(has_custom_logo()) the_custom_logo(); else { ?><a class="ss-brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="ss-brand-mark"><img src="<?php echo esc_url(SMARTSITE_URI . '/assets/img/smartsite-s.png'); ?>" width="36" height="42" alt="" decoding="async"></span><span>Smart<span>Site</span><small>.ie</small></span></a><?php } ?><p>Practical IT infrastructure, open-source systems and digital solutions for growing businesses.</p>
<?php $email=get_theme_mod('smartsite_email'); $phone=get_theme_mod('smartsite_phone'); if($email): ?><a href="mailto:<?php echo esc_attr(antispambot($email)); ?>"><?php echo esc_html(antispambot($email)); ?></a><?php endif; if($phone): ?><a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/','',$phone)); ?>"><?php echo esc_html($phone); ?></a><?php endif; ?></div>
<div><h4>Solutions</h4><?php if(has_nav_menu('footer')) wp_nav_menu(array('theme_location'=>'footer','container'=>false,'menu_class'=>'ss-footer-menu','depth'=>1)); else { ?><a href="<?php echo esc_url(home_url('/it-infrastructure/')); ?>">IT Infrastructure</a><a href="<?php echo esc_url(home_url('/open-source-solutions/')); ?>">Open Source</a><a href="<?php echo esc_url(home_url('/server-cloud/')); ?>">Server & Cloud</a><a href="<?php echo esc_url(home_url('/website-development/')); ?>">Website Development</a><?php } ?></div>
<div><h4>Explore</h4><a href="<?php echo esc_url(home_url('/blog/')); ?>">Insights & Blog</a><a href="<?php echo esc_url(home_url('/about/')); ?>">About SmartSite</a><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a><?php $privacy=get_privacy_policy_url(); if($privacy): ?><a href="<?php echo esc_url($privacy); ?>">Privacy Policy</a><?php endif; ?></div>
<div class="ss-footer-cta"><span class="ss-kicker">HAVE A PROJECT IN MIND?</span><h3>Let’s make your IT work smarter.</h3><a href="<?php echo esc_url(home_url('/contact/')); ?>">Talk to our team ↗</a></div>
</div><div class="ss-container ss-footer-bottom"><span>© <?php echo esc_html(wp_date('Y')); ?> SmartSite. All rights reserved.</span><span><?php echo esc_html(get_theme_mod('smartsite_footer_note','Practical technology. Built around your needs.')); ?></span>
<div class="ss-footer-social" aria-label="SmartSite social links">
  <a href="https://www.facebook.com/SmartSiteIE/" target="_blank" rel="noopener noreferrer" aria-label="SmartSite on Facebook" title="Facebook">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2.3H7.6V13h2.7v8h3.2z"/></svg>
  </a>
  <a href="https://github.com/ravxvx" target="_blank" rel="noopener noreferrer" aria-label="SmartSite on GitHub" title="GitHub">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 .9a11.1 11.1 0 0 0-3.5 21.6c.6.1.8-.3.8-.6v-2.1c-3.1.7-3.8-1.3-3.8-1.3-.5-1.3-1.2-1.6-1.2-1.6-1-.7.1-.7.1-.7 1.1.1 1.7 1.1 1.7 1.1 1 .1.7 2.2 3.8 1.6.1-.7.4-1.2.7-1.5-2.5-.3-5.1-1.3-5.1-5.5 0-1.2.4-2.1 1.1-2.9-.1-.3-.5-1.4.1-2.9 0 0 .9-.3 3 1.1a10.4 10.4 0 0 1 5.5 0c2.1-1.4 3-1.1 3-1.1.6 1.5.2 2.6.1 2.9.7.8 1.1 1.7 1.1 2.9 0 4.2-2.6 5.2-5.1 5.5.4.3.8 1 .8 2v3c0 .3.2.7.8.6A11.1 11.1 0 0 0 12 .9z"/></svg>
  </a>
</div>
</div></footer>
