<?php
/*
    Comparison with Maps Marker Pro below the form of the page "Upgrade to Pro" - Maps Marker Lite
    Included by leaflet-pro-upgrade.php. A shortened copy of https://www.mapsmarker.com/upgrade-from-leaflet-maps-marker/
    in its look (inc/css/pro-upgrade.css). Nothing is loaded from another server: the screenshots are files of the
    plugin (inc/img/pro-upgrade/). No prices and no version numbers of Maps Marker Pro, because an installed
    version cannot follow changes of the website - the full page is linked at the end.
*/
//info prevent file from being accessed directly
if ( !defined( 'ABSPATH' ) ) { die ("Please do not access this file directly. Thanks!<br/><a href='https://www.mapsmarker.com/go'>www.mapsmarker.com</a>"); }

global $wpdb;
$lmm_details_options = get_option( 'leafletmapsmarker_options' );
$lmm_details_shortcode = ( is_array( $lmm_details_options ) && !empty( $lmm_details_options['shortcode'] ) ) ? (string) $lmm_details_options['shortcode'] : 'mapsmarker';
$lmm_details_yes = __( 'Yes', 'leaflet-maps-marker' );
$lmm_details_no = __( 'No', 'leaflet-maps-marker' );
//info: set by leaflet-pro-upgrade.php - the view after the first activation offers the way on to the first map
$lmm_details_first_run = isset( $lmm_pu_first_run ) ? (bool) $lmm_pu_first_run : false;
$lmm_details_can_install = isset( $lmm_pu_can_install ) ? (bool) $lmm_pu_can_install : false;

//info: each screenshot is file name in inc/img/pro-upgrade/, feature, description, alternative text - taken from the landing page, cut to 600 x 450 pixels
$lmm_details_shots = array(
	array( 'gpx-tracks', __( 'GPX tracks', 'leaflet-maps-marker' ), __( 'With elevation profile, several tracks on one map', 'leaflet-maps-marker' ), __( 'Two GPX tracks on one map with the elevation profile below', 'leaflet-maps-marker' ) ),
	array( 'marker-clustering', __( 'Marker clustering', 'leaflet-maps-marker' ), __( 'Nearby markers are grouped until visitors zoom in', 'leaflet-maps-marker' ), __( 'Markers grouped into a cluster that shows their number', 'leaflet-maps-marker' ) ),
	array( 'address-search', __( 'Address search for visitors', 'leaflet-maps-marker' ), __( 'Search box on the map; the list of markers sorts by distance', 'leaflet-maps-marker' ), __( 'Search box on the map with an address and the place marked', 'leaflet-maps-marker' ) ),
	array( 'filters', __( 'Filters', 'leaflet-maps-marker' ), __( 'Visitors switch groups of markers on and off', 'leaflet-maps-marker' ), __( 'Filter box on the map with three groups of markers', 'leaflet-maps-marker' ) ),
);

//info: each row is feature, Maps Marker Lite, Maps Marker Pro - only what was checked against the code of this version
$lmm_details_compare = array(
	__( 'On your maps', 'leaflet-maps-marker' ) => array(
		array( __( 'GPX tracks with elevation profile', 'leaflet-maps-marker' ), $lmm_details_no, __( 'Yes, several tracks on one map', 'leaflet-maps-marker' ) ),
		array( __( 'Marker clustering', 'leaflet-maps-marker' ), $lmm_details_no, $lmm_details_yes ),
		array( __( 'Address search for visitors', 'leaflet-maps-marker' ), $lmm_details_no, __( 'Search box on the map; the list of markers sorts by distance from the place searched', 'leaflet-maps-marker' ) ),
		array( __( 'Filters', 'leaflet-maps-marker' ), $lmm_details_no, __( 'Visitors switch groups of markers on and off', 'leaflet-maps-marker' ) ),
		array( __( 'List of markers below the map', 'leaflet-maps-marker' ), __( 'Simple list', 'leaflet-maps-marker' ), __( 'With search, sorting and pages; a click opens the popup', 'leaflet-maps-marker' ) ),
		array( __( 'Show the position of the visitor', 'leaflet-maps-marker' ), $lmm_details_no, $lmm_details_yes ),
		array( __( 'Your own image as a map (floor plans, site plans)', 'leaflet-maps-marker' ), $lmm_details_no, $lmm_details_yes ),
		array( __( 'Basemaps', 'leaflet-maps-marker' ), __( 'OpenStreetMap, Google, Bing, Mapbox, custom WMTS', 'leaflet-maps-marker' ), __( 'More than 50, many of them without an API key', 'leaflet-maps-marker' ) ),
	),
	__( 'Managing maps and markers', 'leaflet-maps-marker' ) => array(
		array( __( 'One marker on several maps', 'leaflet-maps-marker' ), $lmm_details_no, $lmm_details_yes ),
		array( __( 'Duplicate maps and markers, bulk actions for selected ones', 'leaflet-maps-marker' ), $lmm_details_no, $lmm_details_yes ),
		array( __( 'Upload your own marker icons', 'leaflet-maps-marker' ), __( 'Only by FTP', 'leaflet-maps-marker' ), __( 'In WordPress', 'leaflet-maps-marker' ) ),
		array( __( 'Import and export of markers (CSV, GeoJSON)', 'leaflet-maps-marker' ), $lmm_details_no, $lmm_details_yes ),
		array( __( 'Backup and restore of the settings', 'leaflet-maps-marker' ), $lmm_details_no, $lmm_details_yes ),
	),
	__( 'Updates and support', 'leaflet-maps-marker' ) => array(
		array( __( 'Development', 'leaflet-maps-marker' ), __( 'Security and bug fixes; the next major version is built on the code of Maps Marker Pro', 'leaflet-maps-marker' ), __( 'Regular releases with new features', 'leaflet-maps-marker' ) ),
		array( __( 'Support', 'leaflet-maps-marker' ), __( 'Community forum on wordpress.org', 'leaflet-maps-marker' ), __( 'By email and through the helpdesk', 'leaflet-maps-marker' ) ),
		array( __( 'Price', 'leaflet-maps-marker' ), __( 'Free', 'leaflet-maps-marker' ), __( '10% off every plan with the code LMM-UPGRADE', 'leaflet-maps-marker' ) ),
	),
);

$lmm_details_steps = array(
	array(
		__( 'Make a backup', 'leaflet-maps-marker' ),
		sprintf( __( 'Files and database, above all the tables %1$s and %2$s.', 'leaflet-maps-marker' ), $wpdb->prefix . 'leafletmapsmarker_layers', $wpdb->prefix . 'leafletmapsmarker_markers' ),
	),
	array(
		__( 'Install Maps Marker Pro', 'leaflet-maps-marker' ),
		__( 'The button at the top of this page downloads and installs it. Then deactivate Maps Marker Lite on the page "Plugins", activate Maps Marker Pro and start the trial or enter your license key.', 'leaflet-maps-marker' ),
	),
	array(
		__( 'Migrate the data', 'leaflet-maps-marker' ),
		__( 'In Maps Marker Pro, open "Tools" and "Data migration", click "Check migration", then "Start migration". Your maps keep their IDs.', 'leaflet-maps-marker' ),
	),
	array(
		__( 'Check your pages', 'leaflet-maps-marker' ),
		__( 'Shortcodes of layer maps work as before. For maps of a single marker the check shows a new shortcode that keeps the old look.', 'leaflet-maps-marker' ),
	),
);

$lmm_details_questions = array(
	array(
		__( 'Do I lose my maps?', 'leaflet-maps-marker' ),
		__( 'No. The migration copies your layers and markers into Maps Marker Pro and leaves the data of Maps Marker Lite unchanged. You can delete Maps Marker Lite once all maps are right.', 'leaflet-maps-marker' ),
	),
	array(
		__( 'Do I have to change my shortcodes?', 'leaflet-maps-marker' ),
		sprintf( __( 'Not for layer maps: they keep their IDs, so %s works as before. Maps of a single marker still show their marker; to keep their old look, use the new shortcode the migration check shows you.', 'leaflet-maps-marker' ), '[' . $lmm_details_shortcode . ' layer="1"]' ),
	),
	array(
		__( 'Can I go back to Maps Marker Lite?', 'leaflet-maps-marker' ),
		__( 'Yes. Deactivate Maps Marker Pro and activate Maps Marker Lite: it shows its maps as before. Changes you made in Maps Marker Pro after the migration stay there.', 'leaflet-maps-marker' ),
	),
	array(
		__( 'Should I wait for the next version of Maps Marker Lite?', 'leaflet-maps-marker' ),
		__( 'If Maps Marker Lite does what you need today, keep using it: the next major version takes over your maps and shortcodes as a normal update. It starts with the features of the current version, so if you need GPX tracks, a store locator, clustering or imports, Maps Marker Pro is the way. There is no release date yet.', 'leaflet-maps-marker' ),
	),
);
?>
<div id="lmm-pro-upgrade-details">
	<div class="lmm-pu-adds-wrap">
		<div class="lmm-pu-adds">
			<p class="lmm-pu-eyebrow"><?php esc_html_e( 'Maps Marker Pro adds', 'leaflet-maps-marker' ); ?></p>
			<div class="lmm-pu-shots">
				<?php foreach ( $lmm_details_shots as $lmm_details_shot ) { ?>
				<figure>
					<img src="<?php echo esc_url( LEAFLET_PLUGIN_URL . 'inc/img/pro-upgrade/' . $lmm_details_shot[0] . '.webp' ); ?>" width="600" height="450" loading="lazy" alt="<?php echo esc_attr( $lmm_details_shot[3] ); ?>" />
					<figcaption><strong><?php echo esc_html( $lmm_details_shot[1] ); ?></strong> <?php echo esc_html( $lmm_details_shot[2] ); ?></figcaption>
				</figure>
				<?php } ?>
			</div>
			<p class="lmm-pu-credit"><?php esc_html_e( 'Maps in the screenshots: © LocationIQ and OpenStreetMap contributors', 'leaflet-maps-marker' ); ?></p>
		</div>
	</div>

	<div class="lmm-pu-section">
		<p class="lmm-pu-eyebrow"><?php esc_html_e( 'Which one fits', 'leaflet-maps-marker' ); ?></p>
		<h2><?php esc_html_e( 'Stay with Maps Marker Lite or switch to Maps Marker Pro?', 'leaflet-maps-marker' ); ?></h2>
		<p class="lmm-pu-intro">
			<?php esc_html_e( 'Maps Marker Lite is back in development and stays free: this version receives security and bug fixes, and the next major version is built on the code of Maps Marker Pro and takes over your maps. Which one fits depends on what your maps have to do.', 'leaflet-maps-marker' ); ?>
		</p>
		<div class="lmm-details-columns">
			<div class="lmm-details-box">
				<h3><?php esc_html_e( 'Maps Marker Lite is enough if', 'leaflet-maps-marker' ); ?></h3>
				<ul>
					<li><?php esc_html_e( 'you show markers and layers on OpenStreetMap or another basemap of the plugin,', 'leaflet-maps-marker' ); ?></li>
					<li><?php esc_html_e( 'you embed maps with shortcodes in posts, pages and widgets,', 'leaflet-maps-marker' ); ?></li>
					<li><?php esc_html_e( 'the support forum on wordpress.org is enough help for you.', 'leaflet-maps-marker' ); ?></li>
				</ul>
			</div>
			<div class="lmm-details-box lmm-details-box-pro">
				<h3><?php esc_html_e( 'Switch to Maps Marker Pro if', 'leaflet-maps-marker' ); ?></h3>
				<ul>
					<li><?php esc_html_e( 'you need GPX tracks, a store locator, marker clustering or imports,', 'leaflet-maps-marker' ); ?></li>
					<li><?php esc_html_e( 'you want image maps and floor plans, or cookie consent with Complianz,', 'leaflet-maps-marker' ); ?></li>
					<li><?php esc_html_e( 'you want support by email and through the helpdesk.', 'leaflet-maps-marker' ); ?></li>
				</ul>
			</div>
		</div>
	</div>

	<div class="lmm-pu-section lmm-pu-band" id="lmm-pu-compare">
		<p class="lmm-pu-eyebrow"><?php esc_html_e( 'Comparison', 'leaflet-maps-marker' ); ?></p>
		<h2><?php esc_html_e( 'What you get when you switch', 'leaflet-maps-marker' ); ?></h2>
		<div class="lmm-pu-scroll">
			<table id="lmm-details-compare">
				<thead>
					<tr>
						<th scope="col" style="width:34%;"><?php esc_html_e( 'Feature', 'leaflet-maps-marker' ); ?></th>
						<th scope="col" style="width:26%;">Maps Marker Lite</th>
						<th scope="col" class="lmm-pu-col-pro">Maps Marker Pro</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ( $lmm_details_compare as $lmm_details_group => $lmm_details_rows ) { ?>
					<tr class="lmm-details-group"><th scope="colgroup" colspan="3"><?php echo esc_html( $lmm_details_group ); ?></th></tr>
					<?php foreach ( $lmm_details_rows as $lmm_details_row ) { ?>
					<tr>
						<th scope="row"><?php echo esc_html( $lmm_details_row[0] ); ?></th>
						<td><span class="<?php echo ( $lmm_details_row[1] === $lmm_details_no ) ? 'lmm-pu-mark lmm-pu-no' : 'lmm-pu-text'; ?>"><?php echo esc_html( $lmm_details_row[1] ); ?></span></td>
						<td class="lmm-pu-col-pro"><span class="lmm-pu-mark lmm-pu-yes"><?php echo esc_html( $lmm_details_row[2] ); ?></span></td>
					</tr>
					<?php } ?>
				<?php } ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="lmm-pu-section">
		<p class="lmm-pu-eyebrow"><?php esc_html_e( 'Migration', 'leaflet-maps-marker' ); ?></p>
		<h2><?php esc_html_e( 'How the move works', 'leaflet-maps-marker' ); ?></h2>
		<p class="lmm-pu-intro"><?php esc_html_e( 'A built-in migration copies your data. Maps Marker Lite and its data stay as they are.', 'leaflet-maps-marker' ); ?></p>
		<ol id="lmm-details-steps">
			<?php foreach ( $lmm_details_steps as $lmm_details_step ) { ?>
			<li><strong><?php echo esc_html( $lmm_details_step[0] ); ?></strong> <?php echo esc_html( $lmm_details_step[1] ); ?></li>
			<?php } ?>
		</ol>
	</div>

	<div class="lmm-pu-section lmm-pu-band lmm-pu-coupon">
		<div class="lmm-pu-coupon-text">
			<p class="lmm-pu-eyebrow"><?php esc_html_e( 'Discount for users of Maps Marker Lite', 'leaflet-maps-marker' ); ?></p>
			<h2><?php esc_html_e( '10% off every plan', 'leaflet-maps-marker' ); ?></h2>
			<p class="lmm-pu-intro"><?php esc_html_e( 'Enter the code LMM-UPGRADE in the cart. The trial has every feature, runs 30 days on your own site and needs no payment details; you can migrate your data during the trial.', 'leaflet-maps-marker' ); ?></p>
		</div>
		<div class="lmm-pu-coupon-actions">
			<div class="lmm-pu-code">LMM-UPGRADE</div>
			<div class="lmm-pu-actions">
				<a class="lmm-pu-btn lmm-pu-btn-primary" href="#lmm-pro-trial"><?php esc_html_e( 'Start the free 30-day trial', 'leaflet-maps-marker' ); ?></a>
				<a class="lmm-pu-btn" href="<?php echo esc_url( LEAFLET_UPGRADE_URL . '#prices' ); ?>" target="_blank"><?php esc_html_e( 'See plans and prices', 'leaflet-maps-marker' ); ?></a>
			</div>
		</div>
	</div>

	<div class="lmm-pu-section">
		<p class="lmm-pu-eyebrow"><?php esc_html_e( 'Good to know', 'leaflet-maps-marker' ); ?></p>
		<h2><?php esc_html_e( 'Questions about the upgrade', 'leaflet-maps-marker' ); ?></h2>
		<div id="lmm-details-questions">
			<?php foreach ( $lmm_details_questions as $lmm_details_number => $lmm_details_question ) { ?>
			<details<?php echo ( 0 === $lmm_details_number ) ? ' open' : ''; ?>>
				<summary><?php echo esc_html( $lmm_details_question[0] ); ?></summary>
				<p><?php echo esc_html( $lmm_details_question[1] ); ?></p>
			</details>
			<?php } ?>
		</div>
		<p class="lmm-pu-more"><?php echo wp_kses( sprintf( esc_html__( 'The full comparison with screenshots, all prices and more questions: %s', 'leaflet-maps-marker' ), '<a href="' . esc_url( LEAFLET_UPGRADE_URL ) . '" target="_blank">mapsmarker.com/upgrade-from-leaflet-maps-marker</a>' ), array( 'a' => array( 'href' => array(), 'target' => array() ) ) ); ?></p>
	</div>

	<div class="lmm-pu-section lmm-pu-cta">
		<div class="lmm-pu-cta-text">
			<h2><?php esc_html_e( 'Bring your maps along.', 'leaflet-maps-marker' ); ?></h2>
			<p><?php esc_html_e( 'Try Maps Marker Pro on your own site for 30 days. Your shortcodes keep working, and Maps Marker Lite and its data stay untouched until you are sure.', 'leaflet-maps-marker' ); ?></p>
		</div>
		<div class="lmm-pu-actions">
			<?php if ( $lmm_details_can_install ) { ?>
			<button type="submit" form="lmm-pro-trial" class="lmm-pu-btn lmm-pu-btn-primary"><?php esc_html_e( 'Sounds good! I will try it now', 'leaflet-maps-marker' ); ?> &raquo;</button>
			<?php } ?>
			<?php if ( $lmm_details_first_run ) { ?>
			<a class="lmm-pu-btn lmm-pu-btn-on-dark" href="<?php echo esc_url( LEAFLET_WP_ADMIN_URL . 'admin.php?page=leafletmapsmarker_marker' ); ?>"><?php esc_html_e( 'Create my first map', 'leaflet-maps-marker' ); ?></a>
			<?php } ?>
		</div>
	</div>
</div>