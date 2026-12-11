<?php
/*
    Admin footer for APIS page - Maps Marker Pro
*/
?>

<?php
//info prevent file from being accessed directly
if (basename($_SERVER['SCRIPT_FILENAME']) == 'admin-header-apis.php') { die ("Please do not access this file directly. Thanks!<br/><a href='https://www.mapsmarker.com/go'>www.mapsmarker.com</a>"); }
$pro_feature_banner_inline = ' <a href="' . LEAFLET_WP_ADMIN_URL . 'admin.php?page=leafletmapsmarker_pro_upgrade" title="' . esc_attr__('This feature is available in the pro version only! Click here to find out how you can start a free 30-day-trial easily','leaflet-maps-marker') . '"><img src="'. LEAFLET_PLUGIN_URL .'inc/img/pro-feature-banner.png" width="75" height="15" style="display:inline;" /></a>';

echo '<div class="updated" style="padding:10px;margin:10px 0;clear:both;">';
echo '<h3 style="margin:10px 0;">' . esc_html__('Leaflet Maps Marker becomes Maps Marker Lite','leaflet-maps-marker') . '</h3>';
echo '<p>' . esc_html__('The plugin is back in development. The next major version, Maps Marker Lite, is built on the code of Maps Marker Pro and takes over your maps. There is no release date yet. Until then, this version receives security and bug fixes.','leaflet-maps-marker') . ' <a href="' . esc_url(LEAFLET_RELEASE_NOTES_URL . rawurlencode((string) get_option('leafletmapsmarker_version'))) . '" target="_blank">' . esc_html__('See what is new in this version','leaflet-maps-marker') . '</a></p>';
echo '<p>' . esc_html__('Need more features today? Maps Marker Pro takes over your maps and markers with their IDs, so your shortcodes keep working, and it leaves the data of Leaflet Maps Marker untouched until you are sure.','leaflet-maps-marker') . '</p>';
echo '<p><strong>' . esc_html__('10% off every plan with the code LMM-UPGRADE.','leaflet-maps-marker') . '</strong></p>';
echo '<p><a class="button button-primary" href="' . esc_url(LEAFLET_UPGRADE_URL) . '" target="_blank">' . esc_html__('Upgrade to Maps Marker Pro','leaflet-maps-marker') . '</a> &nbsp; <a class="button button-secondary" href="' . esc_url(LEAFLET_WP_ADMIN_URL . 'admin.php?page=leafletmapsmarker_pro_upgrade') . '">' . esc_html__('Start the free 30-day trial','leaflet-maps-marker') . '</a></p>';
echo '</div>';
