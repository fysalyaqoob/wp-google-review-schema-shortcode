=== SchemaPull – Review Schema Shortcode for Google Places ===
Contributors: fysalyaqoob
Tags: schema, json-ld, google reviews, localbusiness, structured data
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Lightweight shortcode that outputs cached LocalBusiness and optional WebApplication JSON-LD schema from the Google Places API.

== Description ==

SchemaPull – Review Schema Shortcode for Google Places adds a lightweight `[schemapull]` shortcode that fetches your business rating, review count, reviews, and address details from the Google Places API, caches the response in a WordPress transient, and outputs valid JSON-LD structured data in your page footer.

Built by [Faisal Yaqoob](https://www.fysalyaqoob.com/), SchemaPull adds zero front-end CSS or JavaScript and keeps your API key safely in `wp-config.php` instead of the database.

= Key Features =

* **Dynamic LocalBusiness Schema:** Outputs `LocalBusiness`, `PostalAddress`, `AggregateRating`, and `Review` JSON-LD from Google Places.
* **Built-In Transient Caching:** Caches API responses for 12 hours by default (configurable via `cache_hours`) so visitors never wait on live API calls.
* **Optional WebApplication Schema:** Pass `webapp="true"` with customizable `app_category`, `price`, `currency`, and `screenshot` attributes.
* **Clean Overrides:** Override `name`, `description`, `phone`, `image`, or any address field directly in the shortcode.
* **Zero Front-End Bloat:** No stylesheets, no scripts, and automatic fallback to your theme's Custom Logo or Site Icon.
* **Config-Level API Key Security:** Reads `SCHEMAPULL_PLACES_API_KEY` from `wp-config.php` rather than storing credentials in `wp_options`.

= External Services =

This plugin connects to the **Google Maps Platform Places Details API** (`https://maps.googleapis.com/maps/api/place/details/json`) when a page containing the `[schemapull]` shortcode is rendered and no valid cached transient exists. It sends only the configured Google Place ID and your own `SCHEMAPULL_PLACES_API_KEY` defined in `wp-config.php`. No data is sent to the plugin author or any third-party analytics service.

* Google Maps Platform Terms of Service: https://cloud.google.com/maps-platform/terms
* Google Privacy Policy: https://policies.google.com/privacy

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install it from the WordPress Plugins screen.
2. Activate the plugin through the **Plugins** screen in WordPress.
3. Add your Google Places API key to `wp-config.php`:
   `define( 'SCHEMAPULL_PLACES_API_KEY', 'your-google-api-key-here' );`
4. Place the shortcode on any page or post:
   `[schemapull place_id="YOUR_GOOGLE_PLACE_ID"]`

== Frequently Asked Questions ==

= How long are Google Places API responses cached? =

Responses are cached in WordPress transients for 12 hours by default. You can change this per shortcode with `cache_hours="24"` (supports `0` to `168` hours).

= Why are all reviews included by default instead of only 5-star reviews? =

Google's review snippet guidelines expect an honest representation of reviews rather than filtering out lower ratings. You can still set `min_rating="4"` if you need a custom threshold.

= Does it leave data behind on uninstall? =

No. Uninstalling the plugin runs `uninstall.php` and deletes all `schemapull_place_*` cached transients.

== Changelog ==

= 1.0.0 =
* Initial public WordPress.org release of SchemaPull – Review Schema Shortcode for Google Places.
* Outputs cached LocalBusiness, PostalAddress, AggregateRating, Review, and optional WebApplication JSON-LD schema via `[schemapull]`.
* Built-in 12-hour transient caching (configurable via `cache_hours`) and clean uninstall via `uninstall.php`.
