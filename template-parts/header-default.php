<a class="ss-skip-link" href="#ss-main-content">Skip to content</a>
<header class="ss-header"><div class="ss-container ss-header-inner">
<div class="ss-brand-wrap"><?php if (has_custom_logo()) { the_custom_logo(); } else { ?><a class="ss-brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="ss-brand-mark"><img src="<?php echo esc_url(SMARTSITE_URI . '/assets/img/smartsite-s.png'); ?>" width="36" height="42" alt="" decoding="async"></span><span>Smart<span>Site</span><small>.ie</small></span></a><?php } ?></div>
<button class="ss-menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="ss-primary-nav"><span></span><span></span><span></span></button>
<nav class="ss-nav" id="ss-primary-nav" aria-label="Primary navigation">
<?php if (has_nav_menu('primary')) { wp_nav_menu(array('theme_location'=>'primary','container'=>false,'menu_class'=>'ss-menu','fallback_cb'=>false)); } else { ?>
<ul class="ss-menu">
<?php $items=array('Home'=>'/','IT Infrastructure'=>'/it-infrastructure/','Open Source'=>'/open-source-solutions/','Server & Cloud'=>'/server-cloud/','Contact'=>'/contact/'); foreach($items as $label=>$path): ?><li><a href="<?php echo esc_url(home_url($path)); ?>"><?php echo esc_html($label); ?></a></li><?php endforeach; ?>
</ul><?php } ?>

<a class="ss-quote" href="<?php echo esc_url(home_url('/contact/')); ?>">Get a quote <span>↗</span></a>
</nav></div></header>
