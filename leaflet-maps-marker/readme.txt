=== Maps Marker Lite (formerly Leaflet Maps Marker) ===
Contributors:      harmr, waseem_senjer
Tags:              map, maps, openstreetmap, leaflet, google maps
Requires at least: 5.0
Tested up to:      7.2
Stable tag:        3.13
Requires PHP:      7.4
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Maps with markers and layers on OpenStreetMap, embedded with a shortcode. Free, and back in development as Maps Marker Lite.

== Description ==

**Maps Marker Lite shows places on maps in WordPress.** Pin a place with a marker, group markers in layers and embed the map with a shortcode in posts, pages and widgets. The maps are built with [Leaflet](https://leafletjs.com) and show OpenStreetMap by default. The plugin is free.

Until version 3.12.10 the plugin was called Leaflet Maps Marker. Your maps, shortcodes and settings stay as they are.

= What Maps Marker Lite does =

* **Marker maps**: one place with an icon and a popup with text, images and links
* **Layer maps**: many markers on one map, with an optional list of the markers below the map
* **Icons**: 176 icons of the [Map Icons Collection](https://mapicons.mapsmarker.com) are included, and you can add your own to the icon folder
* **Popups** with a link for directions via Google Maps, yournavigation.org, openrouteservice.org or Bing Maps
* **Basemaps**: OpenStreetMap, basemap.at for Austria, Google Maps with your own API key, and your own basemaps, overlays and WMS layers
* **Address search** when you place a marker, with your own API key for Google or MapQuest
* **Shortcode**, e.g. `[mapsmarker marker="1"]` or `[mapsmarker layer="1"]`, and a button in the classic editor that inserts it
* **Widget** with your most recent markers
* **Tools** that change the basemap, size, zoom and other settings of all your maps at once
* 45 translations, RTL support, WordPress Multisite

= Back in development =

Since 2020 the plugin received only occasional security updates. Version 3.13 is the first step back: security fixes, fixes for current versions of WordPress, and every change tested automatically before it is released. Version 3 receives security and bug fixes.

**The next major version of Maps Marker Lite is built on the code of Maps Marker Pro** and takes over your existing maps. It stays free and keeps its place in the directory, so you get it as a normal update. There is no release date yet; a beta comes first.

= When your maps need more: Maps Marker Pro =

[Maps Marker Pro](https://www.mapsmarker.com/upgrade-from-leaflet-maps-marker/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade), from the same team in Vienna, Austria, takes over your maps and markers with their IDs, so your shortcodes keep working, and it leaves the data of Maps Marker Lite untouched until you are sure. It adds:

* **GPX tracks** with elevation profile, several tracks on one map
* **Store locator**: search by address, sort by distance, filter by layer
* **Marker clustering** for maps with many markers
* **Import** markers from CSV or GeoJSON
* **More than 50 basemaps**, 21 of them without an API key (OpenStreetMap, Google, HERE, TomTom, Azure Maps, Stadia and more)
* **Image maps and floor plans** with your own image as basemap
* **Multilingual maps** with WPML and Polylang, **consent integration** with Complianz
* **Shortcode, database and JavaScript APIs** and hooks for developers
* **Support** by email and helpdesk from Robert and his team

Every plan has every feature. The license key never expires and nothing renews automatically.

**10% off every plan with the code LMM-UPGRADE.** [Maps Marker Lite or Maps Marker Pro?](https://www.mapsmarker.com/upgrade-from-leaflet-maps-marker/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade) · [All features](https://www.mapsmarker.com/features/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade) · [Live demos](https://www.mapsmarker.com/live-demos/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade) · [Free 30-day trial](https://www.mapsmarker.com/trial/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade)

= How to move your maps to Maps Marker Pro =

1. Make a backup of your website, above all the tables `wp_leafletmapsmarker_layers` and `wp_leafletmapsmarker_markers`.
2. Install Maps Marker Pro. Deactivate Maps Marker Lite, then activate Maps Marker Pro and enter your license key or start the trial.
3. In **Maps Marker Pro → Tools → Data migration**, click **Check migration**, then **Start migration**.
4. Layer map shortcodes work as before. For maps of a single marker, the check shows a new shortcode that keeps the old look.

[Step-by-step guide](https://www.mapsmarker.com/docs/get-started/move-from-leaflet-maps-marker-to-pro/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade)

== Installation ==

1. In WordPress, go to **Plugins → Add New** and search for **Maps Marker Lite**.
2. Click **Install Now**, then **Activate**.
3. Go to **Maps Marker Lite → Add new marker**, set the place of the marker on the map and save.
4. Copy the shortcode shown in the editor, e.g. `[mapsmarker marker="1"]`, into a post or page.

== Frequently Asked Questions ==

= Is Maps Marker Lite the same plugin as Leaflet Maps Marker? =

Yes. The plugin has its new name since version 3.13. Its maps, shortcodes, settings and its address in the plugin directory are unchanged, and there is nothing to do after the update.

= Does Maps Marker Lite stay free? =

Yes. Maps Marker Lite is free software under the GPL, and the next major version stays free as well.

= What changes with the next major version? =

It is built on the code of Maps Marker Pro and takes over your existing maps. It will use the version numbers of Maps Marker Pro, so the version number jumps with that update. There is no release date yet; a beta comes first. Until then, version 3 keeps receiving security and bug fixes.

= Is Maps Marker Lite enough for me, or do I need Maps Marker Pro? =

Maps Marker Lite is enough if you show markers and layers on OpenStreetMap or another basemap of the plugin and embed the maps with shortcodes. Maps Marker Pro is for maps that need GPX tracks, a store locator, marker clustering, imports, image maps or support by email. [Compare both](https://www.mapsmarker.com/upgrade-from-leaflet-maps-marker/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade)

= Do I lose my maps when I switch to Maps Marker Pro? =

No. The migration copies your layers and markers into Maps Marker Pro and leaves the data of Maps Marker Lite unchanged. Layer maps keep their IDs, so `[mapsmarker layer="1"]` works as before.

= Can I go back from Maps Marker Pro? =

Yes. Deactivate Maps Marker Pro and activate Maps Marker Lite: it shows its maps as before. Changes you made in Pro after the migration stay in Pro.

= Can I try Maps Marker Pro first? =

Yes. The trial has every feature, runs 30 days on your own site and needs no payment details. [Start the free trial](https://www.mapsmarker.com/trial/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade)

= How do I get the 10% discount? =

Enter the code **LMM-UPGRADE** in the cart under "Got a coupon code?". It applies to a new license of every plan. [Prices](https://www.mapsmarker.com/upgrade-from-leaflet-maps-marker/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade#prices)

= Where do I get help? =

For Maps Marker Lite: the [support forum on wordpress.org](https://wordpress.org/support/plugin/leaflet-maps-marker/). For Maps Marker Pro: the [documentation](https://www.mapsmarker.com/docs/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade) and [support](https://www.mapsmarker.com/support/?utm_source=wordpress.org&utm_medium=readme&utm_campaign=lmm-upgrade) from Robert and his team.

== Screenshots ==

1. A marker map on a page: the marker with its popup on OpenStreetMap
2. A layer map on a page: several markers with their icons and the list of markers below the map
3. Editor for a marker map: set the place, choose an icon and write the text of the popup
4. Editor for a layer map: size, center and zoom of the map and the markers of the layer
5. List of all markers
6. Tools: change the settings of all your maps at once
7. Settings: basemaps, defaults for new maps, address search and more

== Other Notes ==

= License =
Maps Marker Lite is free software: you can use it free of charge on personal and commercial websites. You can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation; either version 2 of the License, or (at your option) any later version. This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details: [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)

= Libraries shipped with the plugin =
* [Leaflet](https://leafletjs.com) 0.7.7, Copyright (c) 2010-2017 Vladimir Agafonkin, Copyright (c) 2010-2011 CloudMade, license: BSD 2-Clause
* Google Maps and Bing Maps layers from [leaflet-plugins](https://github.com/shramov/leaflet-plugins), Copyright (c) 2011-2015 Pavel Shramov, Bruno Bergot, license: MIT
* [Select2](https://github.com/select2/select2) 3.5.4, Copyright 2014 Igor Vaynberg, license: Apache License 2.0 or GPL v2
* [autocomplete.js](https://github.com/algolia/autocomplete.js) 0.21.7, Copyright 2016 Algolia, Inc. and other contributors, license: MIT
* Tabs from [Bootstrap](https://getbootstrap.com) 2.3.2, Copyright 2012 Twitter, Inc., license: Apache License 2.0
* The settings page is based on the WordPress-Settings-API-Class by [Aliso the Geek](http://alisothegeek.com/2011/01/wordpress-settings-api-tutorial-1/)

= Icons and images shipped with the plugin =
* [Map Icons Collection](https://mapicons.mapsmarker.com) by Nicolas Mollet, license: Creative Commons Attribution-ShareAlike 3.0 (CC BY-SA 3.0)
* Map center icon by [Joseph Wain](http://glyphish.com/), license: Creative Commons Attribution (CC BY)
* Plus, JSON, layer, language and CSV icons by [Yusuke Kamiyamane](http://p.yusukekamiyamane.com/), license: Creative Commons Attribution (CC BY)
* Question mark icon by [RandomJabber](http://www.randomjabber.com/)
* Home icon by [Pro Theme Design](http://prothemedesign.com), license: Creative Commons Attribution (CC BY)
* Images for the changelog from the [Firefox release notes](http://www.mozilla.org/en-US/firefox/11.0/releasenotes/), license: Creative Commons Attribution-ShareAlike 3.0 (CC BY-SA 3.0)
* Editor switch icon by AMAZIGH Aneglus, license: GPL
* Submenu icons from the icon sets [Bijou](http://bijou.im) and [Iconic](http://somerandomdude.com/work/iconic/), license: GPL
* Import and export icons by [Momenticons](http://momentumdesignlab.com/), license: Creative Commons Attribution (CC BY)
* Screenshots of Maps Marker Pro on the page "Upgrade to Pro": maps © LocationIQ and [OpenStreetMap](https://www.openstreetmap.org/copyright) contributors

= Services used by the maps =
The plugin loads map images from the provider of the basemap you choose, and this provider sees the IP address of everyone who views the map.

* OpenStreetMap, the default basemap: map data (c) OpenStreetMap contributors, [Open Database License](https://www.openstreetmap.org/copyright)
* basemap.at: data source [basemap.at](https://www.basemap.at), license: Creative Commons Attribution 4.0 (CC BY 4.0)
* Google Maps, Bing Maps and Mapbox: only if you select them, with your own API key or account and under the terms of the provider
* Address search in the editor: Google or MapQuest, only with your own API key, under the terms of the provider
* News in the dashboard widget are read from www.mapsmarker.com. The widget can be switched off in the settings.

= Special thanks to =
* Sindre Wimberger ([http://www.sindre.at](http://www.sindre.at)) for help with bugfixing & geo-consulting
* Julia Loew ([http://www.weiderand.net](http://www.weiderand.net)) for the logo and corporate design of Leaflet Maps Marker
* [Hind](http://www.nanodesu.ru), who originally released a basic Leaflet plugin (not available anymore) that was partly used as a basis for this plugin
* the translators, who are named on the page "Support" of the plugin

= Trademark and copyright =
MapsMarker &reg;
Copyright 2011-2026, MapsMarker.com e.U., All Rights Reserved

== Upgrade Notice ==
= 3.13 =
Security fixes, maps with block themes and translations on current WordPress versions work again. Leaflet Maps Marker is back in development as Maps Marker Lite. No manual actions needed for updating to this version.

== Changelog ==
= 3.13 =
Leaflet Maps Marker is back in development and becomes Maps Marker Lite - see [https://www.mapsmarker.com/lmm-v3.13](https://www.mapsmarker.com/lmm-v3.13) for more details

* new name: Maps Marker Lite (formerly Leaflet Maps Marker) - your maps, shortcodes and settings stay as they are
* new logo in the style of Maps Marker Pro
* security fixes - updating is recommended for all sites
* fix maps not being shown on sites with a block theme
* fix translations shipped with the plugin not being loaded on current WordPress versions
* fix missing warning about unsaved changes on the settings page
* fix news in the dashboard widget, which are now read from www.mapsmarker.com
* fix redirect loop when the address of a removed feature (API, fullscreen map, GeoRSS, KML, QR code) was opened
* fix the installer for Maps Marker Pro reporting a failed download although the plugin was installed
* after an update, the plugin links to the release notes of the installed version
* the page "Upgrade to Pro" compares Maps Marker Lite with Maps Marker Pro and explains how your maps move over
* after the installation, a button of its own leads on to your first map
* removed the links to the affiliate and reseller programmes and the pointer about the simplified editor
* tested with WordPress 7.2 - minimum requirements are now WordPress 5.0 and PHP 7.4

[changelog for all versions](https://www.mapsmarker.com/changelog)