<?php
/**
 * SmartSite Form Guard — spam protection for Fluent Forms (contact, newsletter, home form).
 *
 * Layers: hidden honeypot field, "is a browser" marker, minimum fill time,
 * gibberish / bad phone detection and a per-IP hourly limit.
 * The matching hidden fields are added by assets/js/main.js.
 */
if (!defined('ABSPATH')) exit;

function smartsite_guard_ip_hash() {
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
    return substr(md5($ip . wp_salt()), 0, 12);
}

function smartsite_guard_gibberish($text) {
    $text = trim((string) $text);
    if ($text === '' || strlen($text) < 8) return false;
    if (preg_match('/^(https?:\/\/|www\.)\S+$/i', $text) || strpos($text, '@') !== false) return false;
    // one long "word" with no spaces (e.g. UUsESSHWahqBGbJe)
    if (!preg_match('/\s/', $text) && strlen($text) >= 8) {
        if (preg_match_all('/[a-z][A-Z]/', $text) >= 2) return true;      // random mixed case
        if (strlen($text) >= 14) return true;                             // long text without any space
    }
    return false;
}

function smartsite_guard_check($data) {
    if (!is_array($data)) return 'bad-data';

    if (!empty($data['ss_website'])) return 'honeypot';

    if (!isset($data['ss_js']) || $data['ss_js'] !== 'ok') return 'no-browser-marker';
    $elapsed = isset($data['ss_t']) ? (int) $data['ss_t'] : 0;
    if ($elapsed < 2500) return 'too-fast';

    foreach (array('message', 'description', 'preferred_time', 'company', 'name') as $key) {
        if (isset($data[$key]) && is_string($data[$key]) && smartsite_guard_gibberish($data[$key])) {
            return 'gibberish:' . $key;
        }
    }

    if (!empty($data['phone']) && is_string($data['phone'])) {
        $digits = strlen(preg_replace('/\D+/', '', $data['phone']));
        if ($digits < 7 || $digits > 15) return 'phone';
    }

    $key   = 'ss_rl_' . smartsite_guard_ip_hash();
    $count = (int) get_transient($key);
    if ($count >= 5) return 'rate-limit';
    set_transient($key, $count + 1, HOUR_IN_SECONDS);

    return '';
}

function smartsite_guard_validate($errors, $formData, $form = null, $fields = array()) {
    if (!empty($errors)) return $errors;
    $reason = smartsite_guard_check($formData);
    if ($reason === '') return $errors;

    error_log('SmartSite Form Guard blocked: ' . $reason . ' ip=' . smartsite_guard_ip_hash());

    $target = 'message';
    if (is_array($formData)) {
        foreach (array_keys($formData) as $k) {
            if (is_string($k) && $k !== '' && $k[0] !== '_' && strpos($k, 'ss_') !== 0 && strpos($k, 'ak_') !== 0) { $target = $k; break; }
        }
    }
    return array($target => array(__('Sorry, we could not send this. Please check your details and try again, or email us directly.', 'smartsite')));
}
add_filter('fluentform/validation_errors', 'smartsite_guard_validate', 10, 4);
