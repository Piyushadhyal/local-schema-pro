<?php
/**
 * Plugin Name: Local Schema Pro
 * Plugin URI: https://wordpress.org/plugins/local-schema-pro/
 * Description: Add Local Business structured data (JSON-LD) to your WordPress site.
 * Version: 1.0.3
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: local-schema-pro
 * Requires at least: 5.6
 * Requires PHP: 7.2
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add settings page to WordPress admin
 */
function lsp_add_admin_menu() {
    add_options_page(
        'Local Schema Pro',
        'Local Schema Pro', 
        'manage_options',
        'local-schema-pro',
        'lsp_settings_page'
    );
}
add_action('admin_menu', 'lsp_add_admin_menu');

/**
 * Display settings page
 */
function lsp_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html__('Local Schema Pro', 'local-schema-pro'); ?></h1>
        
        <div class="card" style="max-width: 600px;">
            <h2 class="title"><?php echo esc_html__('Business Information', 'local-schema-pro'); ?></h2>
            <p><?php echo esc_html__('Fill in your business details for structured data.', 'local-schema-pro'); ?></p>
            
            <form method="post" action="options.php">
                <?php settings_fields('lsp_settings_group'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="lsp_business_name"><?php echo esc_html__('Business Name *', 'local-schema-pro'); ?></label></th>
                        <td>
                            <input type="text" id="lsp_business_name" name="lsp_business_name" value="<?php echo esc_attr(get_option('lsp_business_name', '')); ?>" class="regular-text" required>
                            <p class="description"><?php echo esc_html__('Official business name', 'local-schema-pro'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><label for="lsp_street_address"><?php echo esc_html__('Street Address *', 'local-schema-pro'); ?></label></th>
                        <td>
                            <textarea id="lsp_street_address" name="lsp_street_address" rows="3" class="large-text" required><?php echo esc_textarea(get_option('lsp_street_address', '')); ?></textarea>
                            <p class="description"><?php echo esc_html__('Complete street address', 'local-schema-pro'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><label for="lsp_phone"><?php echo esc_html__('Phone Number *', 'local-schema-pro'); ?></label></th>
                        <td>
                            <input type="tel" id="lsp_phone" name="lsp_phone" value="<?php echo esc_attr(get_option('lsp_phone', '')); ?>" class="regular-text" required>
                            <p class="description"><?php echo esc_html__('Primary business phone', 'local-schema-pro'); ?></p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row"><label for="lsp_business_type"><?php echo esc_html__('Business Type', 'local-schema-pro'); ?></label></th>
                        <td>
                            <select id="lsp_business_type" name="lsp_business_type" class="regular-text">
                                <option value="LocalBusiness" <?php selected(get_option('lsp_business_type', 'LocalBusiness'), 'LocalBusiness'); ?>>
                                    <?php echo esc_html__('Local Business', 'local-schema-pro'); ?>
                                </option>
                                <option value="Store" <?php selected(get_option('lsp_business_type'), 'Store'); ?>>
                                    <?php echo esc_html__('Store', 'local-schema-pro'); ?>
                                </option>
                                <option value="Restaurant" <?php selected(get_option('lsp_business_type'), 'Restaurant'); ?>>
                                    <?php echo esc_html__('Restaurant', 'local-schema-pro'); ?>
                                </option>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(esc_html__('Save Settings', 'local-schema-pro')); ?>
            </form>
        </div>
    </div>
    <?php
}

/**
 * Register and sanitize settings
 */
function lsp_register_settings() {
    register_setting('lsp_settings_group', 'lsp_business_name', 'sanitize_text_field');
    register_setting('lsp_settings_group', 'lsp_street_address', 'sanitize_textarea_field');
    register_setting('lsp_settings_group', 'lsp_phone', 'sanitize_text_field');
    register_setting('lsp_settings_group', 'lsp_business_type', 'sanitize_text_field');
}
add_action('admin_init', 'lsp_register_settings');

/**
 * Output JSON-LD schema in footer
 */
function lsp_output_schema() {
    $business_name = get_option('lsp_business_name', '');
    $address = get_option('lsp_street_address', '');
    $phone = get_option('lsp_phone', '');
    
    if (empty($business_name) || empty($address) || empty($phone)) {
        return;
    }
    
    $business_type = get_option('lsp_business_type', 'LocalBusiness');
    $site_url = get_site_url();
    
    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => $business_type,
        'name' => $business_name,
        'address' => array('@type' => 'PostalAddress', 'streetAddress' => $address),
        'telephone' => $phone,
        'url' => $site_url,
    );
    
    echo '<script type="application/ld+json">';
    echo wp_json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    echo '</script>';
}
add_action('wp_footer', 'lsp_output_schema');