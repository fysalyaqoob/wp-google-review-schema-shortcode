<?php
/**
 * Shortcode handler and JSON-LD output for Review Schema Shortcode for Google Places.
 *
 * @package review-schema-shortcode-for-google-places
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class GRSS_Shortcode {

	/**
	 * Queued JSON-LD payloads to output in wp_footer.
	 *
	 * @var string[]
	 */
	private static array $schema_blocks = [];

	/**
	 * Register hooks.
	 */
	public static function init(): void {
		add_shortcode( 'google_review_schema', [ __CLASS__, 'render_shortcode' ] );
		add_action( 'wp_footer', [ __CLASS__, 'output_schema_blocks' ], 100 );
	}

	/**
	 * Process the [google_review_schema] shortcode and queue JSON-LD output.
	 *
	 * @param array<string,mixed>|string $atts Raw shortcode attributes.
	 * @return string Empty string (schema is emitted in wp_footer).
	 */
	public static function render_shortcode( $atts ): string {
		$atts = shortcode_atts(
			[
				'place_id'     => '',
				'name'         => '',
				'description'  => '',
				'phone'        => '',
				'image'        => '',
				'street'       => '',
				'locality'     => '',
				'region'       => '',
				'postal'       => '',
				'country'      => '',
				'min_rating'   => '1',
				'cache_hours'  => '12',
				'webapp'       => 'false',
				'app_category' => 'BusinessApplication',
				'price'        => '0',
				'currency'     => 'USD',
				'screenshot'   => '',
			],
			is_array( $atts ) ? $atts : [],
			'google_review_schema'
		);

		$place_id = sanitize_text_field( (string) $atts['place_id'] );
		$api_key  = '';
		if ( defined( 'GRSS_GOOGLE_PLACES_API_KEY' ) ) {
			$api_key = trim( (string) GRSS_GOOGLE_PLACES_API_KEY );
		} elseif ( defined( 'GOOGLE_PLACES_API_KEY' ) ) {
			$api_key = trim( (string) GOOGLE_PLACES_API_KEY );
		}

		if ( '' === $place_id || '' === $api_key ) {
			return '';
		}

		$cache_hours = max( 0, min( 168, absint( $atts['cache_hours'] ) ) );
		$result      = self::fetch_place_details( $place_id, $api_key, $cache_hours );

		if ( empty( $result ) || ! is_array( $result ) ) {
			return '';
		}

		$rating             = isset( $result['rating'] ) ? (float) $result['rating'] : 0.0;
		$total              = isset( $result['user_ratings_total'] ) ? (int) $result['user_ratings_total'] : 0;
		$reviews            = isset( $result['reviews'] ) && is_array( $result['reviews'] ) ? $result['reviews'] : [];
		$address_components = isset( $result['address_components'] ) && is_array( $result['address_components'] ) ? $result['address_components'] : [];

		$api_address = self::parse_address_components( $address_components );

		$business_name = sanitize_text_field( (string) $atts['name'] );
		if ( '' === $business_name ) {
			$business_name = sanitize_text_field( (string) ( $result['name'] ?? '' ) );
		}

		$description = sanitize_text_field( (string) $atts['description'] );
		$phone       = sanitize_text_field( (string) $atts['phone'] );
		if ( '' === $phone ) {
			$phone = sanitize_text_field( (string) ( $result['international_phone_number'] ?? '' ) );
		}

		$image_url = esc_url_raw( (string) $atts['image'] );
		if ( '' === $image_url ) {
			$image_url = self::get_default_site_image_url();
		}

		$street   = '' !== trim( (string) $atts['street'] ) ? sanitize_text_field( (string) $atts['street'] ) : $api_address['street'];
		$locality = '' !== trim( (string) $atts['locality'] ) ? sanitize_text_field( (string) $atts['locality'] ) : $api_address['locality'];
		$region   = '' !== trim( (string) $atts['region'] ) ? sanitize_text_field( (string) $atts['region'] ) : $api_address['region'];
		$postal   = '' !== trim( (string) $atts['postal'] ) ? sanitize_text_field( (string) $atts['postal'] ) : $api_address['postal'];
		$country  = '' !== trim( (string) $atts['country'] ) ? sanitize_text_field( (string) $atts['country'] ) : $api_address['country'];

		$permalink = get_permalink();
		$page_url  = $permalink ? $permalink : home_url( '/' );

		$schema = [
			'@context' => 'https://schema.org',
			'@type'    => 'LocalBusiness',
			'name'     => $business_name,
			'url'      => esc_url_raw( $page_url ),
		];

		if ( '' !== $description ) {
			$schema['description'] = $description;
		}
		if ( '' !== $phone ) {
			$schema['telephone'] = $phone;
		}
		if ( '' !== $image_url ) {
			$schema['image'] = $image_url;
		}

		$postal_address = array_filter(
			[
				'@type'           => 'PostalAddress',
				'streetAddress'   => $street,
				'addressLocality' => $locality,
				'addressRegion'   => $region,
				'postalCode'      => $postal,
				'addressCountry'  => $country,
			],
			static function ( $value ): bool {
				return '' !== $value;
			}
		);

		if ( count( $postal_address ) > 1 ) {
			$schema['address'] = $postal_address;
		}

		if ( $rating > 0 && $total > 0 ) {
			$schema['aggregateRating'] = [
				'@type'       => 'AggregateRating',
				'ratingValue' => $rating,
				'bestRating'  => 5,
				'worstRating' => 1,
				'reviewCount' => $total,
			];
		}

		$min_rating   = max( 1, min( 5, absint( $atts['min_rating'] ) ) );
		$review_items = [];

		foreach ( $reviews as $review ) {
			if ( ! is_array( $review ) ) {
				continue;
			}

			$review_rating = isset( $review['rating'] ) ? (int) $review['rating'] : 0;
			if ( $review_rating < $min_rating || $review_rating > 5 ) {
				continue;
			}

			$author_name = wp_strip_all_tags( (string) ( $review['author_name'] ?? '' ) );
			$review_text = wp_strip_all_tags( (string) ( $review['text'] ?? '' ) );
			$review_time = isset( $review['time'] ) ? (int) $review['time'] : 0;

			if ( '' === $author_name ) {
				continue;
			}

			$item = [
				'@type'        => 'Review',
				'author'       => [
					'@type' => 'Person',
					'name'  => $author_name,
				],
				'reviewRating' => [
					'@type'       => 'Rating',
					'ratingValue' => $review_rating,
					'bestRating'  => 5,
					'worstRating' => 1,
				],
			];

			if ( '' !== $review_text ) {
				$item['reviewBody'] = $review_text;
			}
			if ( $review_time > 0 ) {
				$item['datePublished'] = gmdate( 'c', $review_time );
			}

			$review_items[] = $item;
		}

		if ( ! empty( $review_items ) ) {
			$schema['review'] = $review_items;
		}

		self::queue_schema( $schema );

		if ( 'true' === strtolower( trim( (string) $atts['webapp'] ) ) ) {
			$webapp_schema = [
				'@context'            => 'https://schema.org',
				'@type'               => 'WebApplication',
				'name'                => $business_name,
				'url'                 => esc_url_raw( $page_url ),
				'applicationCategory' => sanitize_text_field( (string) $atts['app_category'] ) ?: 'BusinessApplication',
				'operatingSystem'     => 'All',
				'browserRequirements' => 'Requires JavaScript. Requires HTML5.',
				'inLanguage'          => get_bloginfo( 'language' ) ?: 'en',
				'isFamilyFriendly'    => true,
				'offers'              => [
					'@type'         => 'Offer',
					'price'         => sanitize_text_field( (string) $atts['price'] ),
					'priceCurrency' => strtoupper( sanitize_text_field( (string) $atts['currency'] ) ?: 'USD' ),
				],
				'publisher'           => [
					'@type' => 'Organization',
					'name'  => $business_name,
					'url'   => esc_url_raw( home_url( '/' ) ),
				],
			];

			if ( $rating > 0 && $total > 0 ) {
				$webapp_schema['aggregateRating'] = [
					'@type'       => 'AggregateRating',
					'ratingValue' => $rating,
					'bestRating'  => 5,
					'worstRating' => 1,
					'reviewCount' => $total,
				];
			}

			if ( '' !== $description ) {
				$webapp_schema['description'] = $description;
			}

			$screenshot_url = esc_url_raw( (string) $atts['screenshot'] );
			if ( '' !== $screenshot_url ) {
				$webapp_schema['screenshot'] = $screenshot_url;
			}

			self::queue_schema( $webapp_schema );
		}

		return '';
	}

	/**
	 * Output all queued JSON-LD blocks in the page footer.
	 */
	public static function output_schema_blocks(): void {
		if ( empty( self::$schema_blocks ) ) {
			return;
		}

		foreach ( self::$schema_blocks as $json ) {
			wp_print_inline_script_tag(
				$json,
				[
					'type' => 'application/ld+json',
				]
			);
		}

		self::$schema_blocks = [];
	}

	/**
	 * Fetch place details from Google Places API with transient caching.
	 *
	 * @return array<string,mixed>|null
	 */
	private static function fetch_place_details( string $place_id, string $api_key, int $cache_hours ): ?array {
		$transient_key = 'grss_place_' . md5( $place_id );

		if ( $cache_hours > 0 ) {
			$cached = get_transient( $transient_key );
			if ( is_array( $cached ) ) {
				return $cached;
			}
		}

		$url = add_query_arg(
			[
				'place_id' => $place_id,
				'fields'   => 'name,rating,user_ratings_total,reviews,url,formatted_address,international_phone_number,address_components',
				'key'      => $api_key,
			],
			'https://maps.googleapis.com/maps/api/place/details/json'
		);

		$response = wp_remote_get(
			$url,
			[
				'timeout' => 10,
			]
		);

		if ( is_wp_error( $response ) ) {
			return null;
		}

		if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return null;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( ! is_array( $data ) || empty( $data['result'] ) || ! is_array( $data['result'] ) ) {
			return null;
		}

		if ( $cache_hours > 0 ) {
			set_transient( $transient_key, $data['result'], $cache_hours * HOUR_IN_SECONDS );
		}

		return $data['result'];
	}

	/**
	 * Parse Google Places address_components into PostalAddress fields.
	 *
	 * @param array<int,array<string,mixed>> $components Raw address_components from API.
	 * @return array{street:string,locality:string,region:string,postal:string,country:string}
	 */
	private static function parse_address_components( array $components ): array {
		$street_number = '';
		$route         = '';
		$locality      = '';
		$region        = '';
		$postal        = '';
		$country       = '';

		foreach ( $components as $component ) {
			if ( ! is_array( $component ) || empty( $component['types'] ) || ! is_array( $component['types'] ) ) {
				continue;
			}

			$types = $component['types'];
			if ( in_array( 'street_number', $types, true ) ) {
				$street_number = sanitize_text_field( (string) ( $component['long_name'] ?? '' ) );
			}
			if ( in_array( 'route', $types, true ) ) {
				$route = sanitize_text_field( (string) ( $component['long_name'] ?? '' ) );
			}
			if ( in_array( 'locality', $types, true ) ) {
				$locality = sanitize_text_field( (string) ( $component['long_name'] ?? '' ) );
			}
			if ( in_array( 'administrative_area_level_1', $types, true ) ) {
				$region = sanitize_text_field( (string) ( $component['short_name'] ?? '' ) );
			}
			if ( in_array( 'postal_code', $types, true ) ) {
				$postal = sanitize_text_field( (string) ( $component['long_name'] ?? '' ) );
			}
			if ( in_array( 'country', $types, true ) ) {
				$country = sanitize_text_field( (string) ( $component['short_name'] ?? '' ) );
			}
		}

		$street = trim( $street_number . ' ' . $route );

		return [
			'street'   => $street,
			'locality' => $locality,
			'region'   => $region,
			'postal'   => $postal,
			'country'  => $country,
		];
	}

	/**
	 * Fall back to the site's custom logo or site icon when no image attribute is passed.
	 */
	private static function get_default_site_image_url(): string {
		$custom_logo_id = (int) get_theme_mod( 'custom_logo' );
		if ( $custom_logo_id > 0 ) {
			$logo_url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
			if ( $logo_url ) {
				return esc_url_raw( $logo_url );
			}
		}

		$site_icon = get_site_icon_url( 512 );
		return $site_icon ? esc_url_raw( $site_icon ) : '';
	}

	/**
	 * Safely encode a schema array for inline <script type="application/ld+json"> output.
	 *
	 * @param array<string,mixed> $schema Schema payload.
	 */
	private static function queue_schema( array $schema ): void {
		$encoded = wp_json_encode(
			$schema,
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
		);

		if ( is_string( $encoded ) && '' !== $encoded ) {
			self::$schema_blocks[] = $encoded;
		}
	}
}
