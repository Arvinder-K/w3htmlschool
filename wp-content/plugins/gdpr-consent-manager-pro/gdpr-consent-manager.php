<?php
/*
Plugin Name: GDPR Consent Manager Pro
Description: Smart GDPR Consent Mode v2 with EU / Non-EU control.
Version: 3.0
*/

defined('ABSPATH') || exit;

if (is_admin()) {
    require_once plugin_dir_path(__FILE__) . 'admin/settings-page.php';
}

function gcm_get_settings() {
    return [
        'gtm_id' => get_option('gcm_gtm_id', ''),
        'enable_analytics' => get_option('gcm_enable_analytics', 'no') === 'yes',
        'enable_marketing' => get_option('gcm_enable_marketing', 'no') === 'yes',
        'region_mode' => get_option('gcm_region_mode', 'eu'),
    ];
}

function gcm_enqueue_scripts() {
    $settings = gcm_get_settings();

    wp_enqueue_script(
        'gcm-consent-banner',
        plugin_dir_url(__FILE__) . 'public/consent-banner.js',
        [],
        '3.0',
        true
    );

    wp_localize_script('gcm-consent-banner', 'gcmSettings', [
        'enable_analytics' => $settings['enable_analytics'] ? 'yes' : 'no',
        'enable_marketing' => $settings['enable_marketing'] ? 'yes' : 'no',
        'region_mode' => $settings['region_mode'],
    ]);
}
add_action('wp_enqueue_scripts', 'gcm_enqueue_scripts');

function gcm_output_consent_header() {
    $settings = gcm_get_settings();
    if (empty($settings['gtm_id'])) return;
    ?>

    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}

    gtag('consent', 'default', {
        ad_storage: 'denied',
        analytics_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        security_storage: 'granted'
    });
    </script>

    <script>
    (function(w,d,s,l,i){
        w[l]=w[l]||[];
        w[l].push({'gtm.start': new Date().getTime(), event:'gtm.js'});
        var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s), dl=l!='dataLayer'?'&l='+l:'';
        j.async=true;
        j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
        f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?php echo esc_js($settings['gtm_id']); ?>');
    </script>

    <?php
}
add_action('wp_head', 'gcm_output_consent_header', 0);
