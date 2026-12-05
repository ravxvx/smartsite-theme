<?php
get_header();
if (is_home()) {
    echo '<main id="ss-main-content">'; smartsite_render_default_home(); echo '</main>';
} elseif (have_posts()) {
    while (have_posts()) { the_post();
        echo '<main id="ss-main-content">';
        if (smartsite_is_elementor_request() || smartsite_has_elementor_content(get_the_ID())) {
            the_content();
        } elseif (trim((string)get_the_content()) !== '') {
            the_content();
        } else {
            smartsite_render_default_home();
        }
        echo '</main>';
    }
} else {
    echo '<main id="ss-main-content">'; smartsite_render_default_home(); echo '</main>';
}
get_footer();
