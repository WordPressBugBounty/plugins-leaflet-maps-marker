<?php
/*
    Installer for Maps Marker Pro - Leaflet Maps Marker Plugin
    Included by leaflet-pro-upgrade.php after the nonce check. Kept in a file of its own:
    if the installer has to be removed, delete this file and replace the form
    in leaflet-pro-upgrade.php by a link to the download.
*/
//info prevent file from being accessed directly
if ( !defined( 'ABSPATH' ) ) { die ("Please do not access this file directly. Thanks!<br/><a href='https://www.mapsmarker.com/go'>www.mapsmarker.com</a>"); }

if ( !current_user_can( 'install_plugins' ) ) {
	wp_die('<br/>' . sprintf(esc_html__('Warning: your user does not have the capability to install new plugins - please contact your administrator (%1s)','leaflet-maps-marker'), '<a href="mailto:' . esc_attr(get_bloginfo('admin_email')) . '">' . esc_html(get_bloginfo('admin_email')) . '</a>' ));
}
//info: short URL used by this installer only - redirects to the same package as https://www.mapsmarker.com/download-pro, which migrates existing data since Maps Marker Pro v4.25
$dl = 'https://www.mapsmarker.com/download-pro-from-lmm';
include_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
//info: the certificate of the server is verified by WordPress - a failed check stops the installation
$upgrader = new Plugin_Upgrader( new Plugin_Upgrader_Skin() );
$lmm_pro_install_result = $upgrader->install( $dl );
//info: check if download and installation were successful
if ( $lmm_pro_install_result === true ) {
	echo '<p>' . esc_html__('Please activate the plugin by clicking the link above','leaflet-maps-marker') . '</p>';
} else {
	echo '<p>' . wp_kses( sprintf(__('The pro plugin package could not be downloaded automatically. Please download the plugin from <a href="%1s">%2s</a> and upload it to the directory /wp-content/plugins on your server manually','leaflet-maps-marker'), esc_url($dl), esc_html($dl)), array( 'a' => array( 'href' => array() ) ) ) . '</p>';
}
