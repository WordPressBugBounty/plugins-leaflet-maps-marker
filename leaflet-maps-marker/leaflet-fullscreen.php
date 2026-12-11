<?php
/*
 * fullscreen feature removed due to request of WordPress plugin team (no direct access of plugin files allowed)
 * in order to use the this feature, please update to Maps Marker Pro
 *
*/
//info: redirect to the home of the site, three folders above wp-content/plugins/leaflet-maps-marker/ - a relative target needs no server variable (SCRIPT_URI is not set on many servers, which ended in a redirect loop)
header('Location: ../../../');
die();
?>