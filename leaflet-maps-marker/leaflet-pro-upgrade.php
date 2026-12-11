<?php
/*
    Pro Upgrade - Leaflet Maps Marker Plugin
*/
//info prevent file from being accessed directly
if (basename($_SERVER['SCRIPT_FILENAME']) == 'leaflet-pro-upgrade.php') { die ("Please do not access this file directly. Thanks!<br/><a href='https://www.mapsmarker.com/go'>www.mapsmarker.com</a>"); }

include('inc' . DIRECTORY_SEPARATOR . 'admin-header.php');
$first_run = (isset($_GET['first_run']) ? 'true' : 'false');
$lmm_pro_readme = WP_PLUGIN_DIR . DIRECTORY_SEPARATOR . 'leaflet-maps-marker-pro' . DIRECTORY_SEPARATOR . 'readme.txt';
$lmm_pro_readme_four = WP_PLUGIN_DIR . DIRECTORY_SEPARATOR . 'maps-marker-pro' . DIRECTORY_SEPARATOR . 'readme.txt';
$action = isset($_POST['action']) ? sanitize_key($_POST['action']) : '';

if ( $action == NULL ) {
	if (file_exists($lmm_pro_readme) || (file_exists($lmm_pro_readme_four)) ) {
		echo '<h1>' . __('Upgrade to pro version','leaflet-maps-marker') . '</h1>';
		echo '<div class="error" style="padding:10px;"><strong>' . __('You already downloaded "Maps Marker Pro" to your server but did not activate the plugin yet!','leaflet-maps-marker') . '</strong></div>';
		if ( current_user_can( 'install_plugins' ) ) {
			echo sprintf(__('Please navigate to <a href="%1$s">Plugins / Installed Plugins</a> and activate the plugin "Maps Marker Pro".','leaflet-maps-marker'), LEAFLET_WP_ADMIN_URL . 'plugins.php');
		} else {
			echo sprintf(__('Please contact your administrator (%1s) to activate the plugin "Maps Marker Pro".','leaflet-maps-marker'), '<a href="mailto:' . get_bloginfo('admin_email') . '?subject=' . esc_attr__('Please activate the plugin "Maps Marker Pro"','leaflet-maps-marker') . '">' . get_bloginfo('admin_email') . '</a>' );
		}
	} else {
		//info: header with both logos, introduction and two buttons, in the look of the landing page on www.mapsmarker.com (inc/css/pro-upgrade.css)
		$lmm_pu_first_run = ( $first_run == 'true' );
		$lmm_pu_can_install = current_user_can( 'install_plugins' );
		echo '<div id="lmm-pro-upgrade">';
		echo '<div class="lmm-pu-section lmm-pu-hero">';
		echo '<div class="lmm-pu-logos">';
		echo '<div class="lmm-pu-logo"><img src="' . esc_url( LEAFLET_PLUGIN_URL . 'inc/img/logo-mapsmarker-lite.svg' ) . '" width="188" height="48" alt="Maps Marker Lite" /><span class="lmm-pu-chip">' . esc_html__( 'Installed and free', 'leaflet-maps-marker' ) . '</span></div>';
		echo '<span class="lmm-pu-arrow" aria-hidden="true"></span>';
		echo '<div class="lmm-pu-logo"><img src="' . esc_url( LEAFLET_PLUGIN_URL . 'inc/img/logo-mapsmarker-pro.svg' ) . '" width="188" height="48" alt="Maps Marker Pro" /><span class="lmm-pu-chip lmm-pu-chip-trial">' . esc_html__( 'Free trial for 30 days', 'leaflet-maps-marker' ) . '</span></div>';
		echo '</div>';
		if ( $lmm_pu_first_run ) {
			//info: opened once after the first activation (inc/install-and-updates.php) - the second button leads on to the first map
			echo '<p class="lmm-pu-eyebrow">' . esc_html( sprintf( __( 'Maps Marker Lite %s is installed', 'leaflet-maps-marker' ), get_option( 'leafletmapsmarker_version' ) ) ) . '</p>';
			echo '<h1>' . esc_html__( 'Thanks for installing Maps Marker Lite.', 'leaflet-maps-marker' ) . ' <span class="lmm-pu-accent">' . esc_html__( 'Want more power for your maps?', 'leaflet-maps-marker' ) . '</span></h1>';
			echo '<p class="lmm-pu-lead">' . esc_html__( 'Maps Marker Lite is free and ready to use: you can create your first map right away. When your maps need more, Maps Marker Pro from the same team adds GPX tracks, marker clustering, a store locator and imports. The trial has every feature, runs 30 days on your own site and needs no payment details.', 'leaflet-maps-marker' ) . '</p>';
		} else {
			echo '<p class="lmm-pu-eyebrow">' . esc_html__( 'Upgrade to Pro', 'leaflet-maps-marker' ) . '</p>';
			echo '<h1>' . esc_html__( 'More power: try Maps Marker Pro for free!', 'leaflet-maps-marker' ) . '</h1>';
			echo '<p class="lmm-pu-lead">' . esc_html__( 'You are using Maps Marker Lite, and it stays free. When your maps need more, Maps Marker Pro from the same team takes over your maps and markers with their IDs, so your shortcodes keep working. The trial has every feature, runs 30 days on your own site and needs no payment details.', 'leaflet-maps-marker' ) . '</p>';
		}
		echo '<form method="post" id="lmm-pro-trial"><input type="hidden" name="action" value="upgrade_to_pro_version" />';
		wp_nonce_field('pro-upgrade-nonce');
		if ( ! $lmm_pu_can_install ) {
			$lmm_pu_admin_email = get_bloginfo( 'admin_email' );
			echo '<p class="lmm-pu-warning">' . sprintf( esc_html__( 'Warning: your user does not have the capability to install new plugins - please contact your administrator (%1s)', 'leaflet-maps-marker' ), '<a href="' . esc_url( 'mailto:' . $lmm_pu_admin_email . '?subject=' . rawurlencode( __( 'Please install the plugin "Maps Marker Pro"', 'leaflet-maps-marker' ) ) ) . '">' . esc_html( $lmm_pu_admin_email ) . '</a>' ) . '</p>';
		}
		echo '<div class="lmm-pu-actions">';
		echo '<input type="submit" name="submit_upgrade_to_pro_version" value="' . esc_attr__( 'Sounds good! I will try it now', 'leaflet-maps-marker' ) . ' &raquo;" class="lmm-pu-btn lmm-pu-btn-primary"' . ( $lmm_pu_can_install ? '' : ' disabled="disabled"' ) . ' />';
		if ( $lmm_pu_first_run ) {
			echo '<a class="lmm-pu-btn" href="' . esc_url( LEAFLET_WP_ADMIN_URL . 'admin.php?page=leafletmapsmarker_marker' ) . '">' . esc_html__( 'Create my first map', 'leaflet-maps-marker' ) . '</a>';
		} else {
			echo '<a class="lmm-pu-btn" href="#lmm-pu-compare">' . esc_html__( 'Compare Lite and Pro', 'leaflet-maps-marker' ) . '</a>';
		}
		echo '</div>';
		echo '</form>';
		echo '<ul class="lmm-pu-meta"><li>' . esc_html__( 'Every feature in the trial', 'leaflet-maps-marker' ) . '</li><li>' . esc_html__( 'No payment details', 'leaflet-maps-marker' ) . '</li><li>' . esc_html__( 'Maps Marker Lite and its data stay untouched', 'leaflet-maps-marker' ) . '</li></ul>';
		echo '</div>';
		//info: shortened copy of the landing page on www.mapsmarker.com - screenshots, comparison, steps of the move, questions
		include(LEAFLET_PLUGIN_DIR . 'inc' . DIRECTORY_SEPARATOR . 'pro-upgrade-details.php');
		echo '</div>';
		echo '<script type="text/javascript">
				//info: toggle advanced menu items - duplicated from admin-footer.php
				jQuery("#show-advanced-menu-items-link, #hide-advanced-menu-items-link").click(function(e) {
					jQuery("#show-advanced-menu-items-link").toggle();
					jQuery("#hide-advanced-menu-items-link").toggle();
					jQuery("#advanced-menu-items").toggle();
				});
				</script>';
	}
} else {
	if (!wp_verify_nonce( $_POST['_wpnonce'], 'pro-upgrade-nonce') ) { wp_die('<br/>'.__('Security check failed - please call this function from the according admin page!','leaflet-maps-marker').''); };
	if ($action == 'upgrade_to_pro_version') {
		//info: the installer is kept in a file of its own - if it has to be removed, delete that file and replace the form above by a link to the download
		include(LEAFLET_PLUGIN_DIR . 'inc' . DIRECTORY_SEPARATOR . 'pro-installer.php');
	}
}
?>
</div>
<!--wrap-->