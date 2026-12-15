<?php

add_action('admin_menu', function () {
    add_options_page('GDPR Consent Manager','GDPR Consent','manage_options','gdpr-consent-manager','gcm_render_settings_page');
});

add_action('admin_init', function () {
    register_setting('gcm_settings', 'gcm_gtm_id');
    register_setting('gcm_settings', 'gcm_enable_analytics');
    register_setting('gcm_settings', 'gcm_enable_marketing');
    register_setting('gcm_settings', 'gcm_region_mode');
});

function gcm_render_settings_page() {
?>
<div class="wrap">
<h1>GDPR Consent Manager</h1>

<form method="post" action="options.php">
<?php settings_fields('gcm_settings'); ?>

<table class="form-table">

<tr>
<th>GTM ID</th>
<td><input type="text" name="gcm_gtm_id" value="<?php echo esc_attr(get_option('gcm_gtm_id')); ?>" class="regular-text"></td>
</tr>

<tr>
<th>Region Mode</th>
<td>
<select name="gcm_region_mode">
<option value="eu" <?php selected(get_option('gcm_region_mode'), 'eu'); ?>>EU (Show Banner)</option>
<option value="non_eu" <?php selected(get_option('gcm_region_mode'), 'non_eu'); ?>>Non-EU (Auto Analytics)</option>
</select>
</td>
</tr>

<tr>
<th>Enable Analytics</th>
<td><input type="checkbox" name="gcm_enable_analytics" value="yes" <?php checked(get_option('gcm_enable_analytics'), 'yes'); ?>></td>
</tr>

<tr>
<th>Enable Marketing</th>
<td><input type="checkbox" name="gcm_enable_marketing" value="yes" <?php checked(get_option('gcm_enable_marketing'), 'yes'); ?>></td>
</tr>

</table>

<?php submit_button(); ?>
</form>
</div>
<?php
}
