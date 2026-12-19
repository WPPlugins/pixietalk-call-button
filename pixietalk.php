<?php
/**
 * Plugin Name:       PixieTalk Call Button
 * Description:       Adds a "Talk to us" call and chat button to your website. Visitors call or message you from the page, with no app and no sign-up.
 * Version:           1.0.0
 * Requires at least: 5.5
 * Requires PHP:      7.2
 * Author:            PixieTech LLC
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pixietalk-call-button
 */

if (!defined('ABSPATH')) {
    exit;
}

const PIXIETALK_OPTION = 'pixietalk_settings';
const PIXIETALK_DEFAULT_SERVER = 'https://talk.pixierobo.com';
const PIXIETALK_APP_URL = 'https://play.google.com/store/apps/details?id=com.pixietech.pixietalk';

/** Saved settings, with defaults filled in. */
function pixietalk_settings() {
    $saved = get_option(PIXIETALK_OPTION, array());
    return wp_parse_args(is_array($saved) ? $saved : array(), array(
        'tenant'  => '',
        'label'   => '',
        'server'  => PIXIETALK_DEFAULT_SERVER,
        // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- the "Hide on pages" setting, not a query parameter.
        'exclude' => '',
        'hide_admins' => 0,
    ));
}

/** Business ID as PixieTalk writes it: letters, digits, dash, underscore. */
function pixietalk_clean_tenant($value) {
    return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $value);
}

/* ── the button on the site ─────────────────────────────────────────── */

function pixietalk_should_show($s) {
    if ($s['tenant'] === '' || is_admin() || is_feed() || is_embed()) {
        return false;
    }
    if (!empty($s['hide_admins']) && current_user_can('manage_options')) {
        return false;
    }
    // Pages the owner asked to leave clean: IDs or slugs, comma separated.
    $skip = array_filter(array_map('trim', explode(',', (string) $s['exclude'])));
    if ($skip && is_singular()) {
        $post = get_queried_object();
        if ($post && (in_array((string) $post->ID, $skip, true) || in_array($post->post_name, $skip, true))) {
            return false;
        }
    }
    return true;
}

add_action('wp_enqueue_scripts', function () {
    $s = pixietalk_settings();
    if (!pixietalk_should_show($s)) {
        return;
    }
    $server = untrailingslashit(esc_url_raw($s['server'])) ?: PIXIETALK_DEFAULT_SERVER;
    // Same file the copy-and-paste snippet loads, so the two never differ.
    // Async on WordPress 6.3 and later; in the footer before that. No version:
    // the PixieTalk server's caching decides when browsers get a new widget.
    // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
    wp_enqueue_script('pixietalk-widget', $server . '/pixietalk-widget.js', array(), null, array('in_footer' => true, 'strategy' => 'async'));
});

// The loader reads its settings from its own <script> tag: added to the tag
// WordPress made, which is otherwise left as it is.
add_filter('script_loader_tag', function ($tag, $handle) {
    if ($handle !== 'pixietalk-widget') {
        return $tag;
    }
    $s = pixietalk_settings();
    $attrs = ' data-tenant="' . esc_attr(pixietalk_clean_tenant($s['tenant'])) . '"';
    if ($s['label'] !== '') {
        $attrs .= ' data-label="' . esc_attr($s['label']) . '"';
    }
    return preg_replace('/<script\b/', '<script' . $attrs, $tag, 1);
}, 10, 2);

/* ── settings page ──────────────────────────────────────────────────── */

add_action('admin_menu', function () {
    add_options_page('PixieTalk', 'PixieTalk', 'manage_options', 'pixietalk', 'pixietalk_render_settings');
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=pixietalk')) . '">Settings</a>');
    return $links;
});

add_action('admin_init', function () {
    register_setting('pixietalk', PIXIETALK_OPTION, array(
        'type' => 'array',
        'sanitize_callback' => function ($in) {
            $in = is_array($in) ? $in : array();
            $server = esc_url_raw(trim(isset($in['server']) ? $in['server'] : ''));
            return array(
                'tenant'  => pixietalk_clean_tenant(isset($in['tenant']) ? trim($in['tenant']) : ''),
                'label'   => sanitize_text_field(isset($in['label']) ? $in['label'] : ''),
                'server'  => $server !== '' ? untrailingslashit($server) : PIXIETALK_DEFAULT_SERVER,
                // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- a setting, not a query parameter.
                'exclude' => sanitize_text_field(isset($in['exclude']) ? $in['exclude'] : ''),
                'hide_admins' => empty($in['hide_admins']) ? 0 : 1,
            );
        },
    ));
});

function pixietalk_render_settings() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $s = pixietalk_settings();
    $name = PIXIETALK_OPTION;
    $site = wp_parse_url(home_url(), PHP_URL_HOST);
    ?>
    <div class="wrap">
        <h1>PixieTalk Call Button</h1>
        <p>Adds a call and chat button to every page of your site. Visitors tap it, talk or type, and you answer in the
            <a href="<?php echo esc_url(PIXIETALK_APP_URL); ?>" target="_blank" rel="noopener noreferrer">PixieTalk app</a>.</p>

        <?php if ($s['tenant'] === '') : ?>
            <div class="notice notice-info inline"><p>Enter your Business ID below to switch the button on. You will find it in the PixieTalk app under <strong>Business</strong>.
                No PixieTalk app yet? <a href="<?php echo esc_url(PIXIETALK_APP_URL); ?>" target="_blank" rel="noopener noreferrer">Get it on Google Play</a>.</p></div>
        <?php else : ?>
            <div class="notice notice-success inline"><p>The button is live on your site.</p></div>
        <?php endif; ?>

        <form method="post" action="options.php">
            <?php settings_fields('pixietalk'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="pt-tenant">Business ID</label></th>
                    <td>
                        <input id="pt-tenant" name="<?php echo esc_attr($name); ?>[tenant]" type="text" class="regular-text"
                               value="<?php echo esc_attr($s['tenant']); ?>" placeholder="e.g. bloom-florist" autocomplete="off">
                        <p class="description">Given to you when your business was set up.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="pt-label">Button text</label></th>
                    <td>
                        <input id="pt-label" name="<?php echo esc_attr($name); ?>[label]" type="text" class="regular-text"
                               value="<?php echo esc_attr($s['label']); ?>" placeholder="Talk to us">
                        <p class="description">Leave empty for “Talk to us”.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="pt-exclude">Hide on pages</label></th>
                    <td>
                        <input id="pt-exclude" name="<?php echo esc_attr($name); ?>[exclude]" type="text" class="regular-text"
                               value="<?php echo esc_attr($s['exclude']); ?>" placeholder="checkout, 42">
                        <p class="description">Optional. Page slugs or IDs, separated by commas.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Administrators</th>
                    <td>
                        <label>
                            <input name="<?php echo esc_attr($name); ?>[hide_admins]" type="checkbox" value="1" <?php checked($s['hide_admins'], 1); ?>>
                            Hide the button while I am logged in
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="pt-server">Server</label></th>
                    <td>
                        <input id="pt-server" name="<?php echo esc_attr($name); ?>[server]" type="url" class="regular-text"
                               value="<?php echo esc_attr($s['server']); ?>">
                        <p class="description">Leave as it is unless you were given a different address.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button('Save'); ?>
        </form>

        <hr>
        <h2>One more step</h2>
        <p>The button only appears on websites you have approved. In the PixieTalk app open <strong>Business → Websites</strong> and add
            <code><?php echo esc_html($site); ?></code>
            (and <code>www.<?php echo esc_html(preg_replace('/^www\./', '', (string) $site)); ?></code> if you use both).</p>
    </div>
    <?php
}

register_uninstall_hook(__FILE__, 'pixietalk_uninstall');
function pixietalk_uninstall() {
    delete_option(PIXIETALK_OPTION);
}
