<?php
/**
 * Plugin Name: Custom Admin Logo
 * Description: Swap the WordPress logo on the login screen and dashboard header with any PNG/SVG.
 * Version: 1.0.0
 * Author: Ashraf Khan
 * Author URI: https://www.linkedin.com/in/heyashrafkhan
 * License: GPL2
 * Text Domain: custom-admin-logo
 * Domain Path: /languages
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Change_Admin_Logo {
    const OPTION_KEY = 'change_admin_logo_url';

    public function __construct() {
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('login_enqueue_scripts', [$this, 'replace_login_logo']);
        add_action('admin_head', [$this, 'replace_admin_logo']);
    }

    public function add_settings_page() {
        add_options_page(
            __('Custom Admin Logo', 'custom-admin-logo'),
            __('Custom Admin Logo', 'custom-admin-logo'),
            'manage_options',
            'custom-admin-logo',
            [$this, 'settings_page_html']
        );
    }

    public function register_settings() {
        register_setting('change_admin_logo_group', self::OPTION_KEY, [
            'type' => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default' => '',
        ]);
    }

    public function settings_page_html() {
        ?>
        <div class="wrap">
            <h1><?php _e('Custom Admin Logo', 'custom-admin-logo'); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('change_admin_logo_group');
                do_settings_sections('change_admin_logo_group');
                $logo_url = esc_url(get_option(self::OPTION_KEY));
                ?>
                <table class="form-table">
                    <tr valign="top">
                        <th scope="row"><?php _e('Logo URL (PNG/SVG)', 'custom-admin-logo'); ?></th>
                        <td>
                            <input type="text" name="<?php echo esc_attr(self::OPTION_KEY); ?>" value="<?php echo $logo_url; ?>" class="regular-text" />
                            <p class="description"><?php _e('Enter the URL to your PNG or SVG logo. You can upload it via Media Library.', 'custom-admin-logo'); ?></p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    public function replace_login_logo() {
        $logo_url = esc_url(get_option(self::OPTION_KEY));
        if (!$logo_url) {
            return;
        }
        ?>
        <style type="text/css">
            body.login div#login h1 a {
                background-image: url('<?php echo $logo_url; ?>');
                background-size: contain;
                width: 100% !important;
                height: 80px !important;
            }
        </style>
        <?php
    }

    public function replace_admin_logo() {
        $logo_url = esc_url(get_option(self::OPTION_KEY));
        if (!$logo_url) {
            return;
        }
        ?>
        <style type="text/css">
            #wp-admin-bar-wp-logo > .ab-item .ab-icon {
                background: url('<?php echo $logo_url; ?>') no-repeat center center !important;
                background-size: contain !important;
                color: transparent !important;
            }
        </style>
        <?php
    }
}

new Change_Admin_Logo();
