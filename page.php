<?php
get_header();
if (have_posts()) : while (have_posts()) : the_post();
  $slug=get_post_field('post_name',get_the_ID());
  $services=smartsite_service_data();
  echo '<main id="ss-main-content" class="ss-page-main">';
  if (smartsite_is_elementor_request() || smartsite_has_elementor_content(get_the_ID())) {
      the_content();
  } elseif (isset($services[$slug])) {
      smartsite_render_service($services[$slug],$slug);
  } else {
      echo '<section class="ss-page-hero"><div class="ss-container"><span class="ss-eyebrow">SMARTSITE / INFORMATION</span><h1>'.esc_html(get_the_title()).'</h1></div></section>';
      echo '<section class="ss-section"><div class="ss-container ss-basic-content">';
      if (is_page('contact')) {
          echo '<p class="ss-lead">Tell us about your project, your current IT setup or the challenge you would like help with.</p><p>Add your Fluent Forms form here using the Elementor editor or a shortcode widget.</p>';
          $email=get_theme_mod('smartsite_email'); if($email) echo '<p><a href="mailto:'.esc_attr(antispambot($email)).'">'.esc_html(antispambot($email)).'</a></p>';
      } elseif (is_page('about')) {
          echo '<p class="ss-lead">SmartSite helps businesses and organisations make technology work better.</p><p>We bring together IT infrastructure, open-source business systems, server management and website development with a practical, security-conscious approach. Our focus is on solutions that are understandable, maintainable and appropriate for each organisation.</p>';
      } else {
          echo '<p class="ss-lead">Welcome to SmartSite. Edit this page with Elementor to add your own content.</p>';
      }
      echo '</div></section>';
  }
  echo '</main>';
endwhile; endif;
get_footer();
