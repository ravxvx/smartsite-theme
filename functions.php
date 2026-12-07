<?php
if (!defined('ABSPATH')) exit;
define('SMARTSITE_VERSION', '2.8.0');
define('SMARTSITE_DIR', get_template_directory());
define('SMARTSITE_URI', get_template_directory_uri());

require_once SMARTSITE_DIR . '/inc/setup.php';
require_once SMARTSITE_DIR . '/inc/content.php';
require_once SMARTSITE_DIR . '/inc/customizer.php';
require_once SMARTSITE_DIR . '/inc/form-guard.php';
