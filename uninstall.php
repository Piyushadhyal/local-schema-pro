<?php
// Prevent direct access
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete all plugin options
delete_option('lsp_business_name');
delete_option('lsp_street_address');
delete_option('lsp_phone');
delete_option('lsp_business_type');
delete_option('lsp_description');
delete_option('lsp_site_url');