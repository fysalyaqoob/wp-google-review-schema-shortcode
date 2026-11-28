# Review Schema Shortcode for Google Places
by Faisal Yaqoob — [fysalyaqoob.com](https://www.fysalyaqoob.com/)

A lightweight WordPress shortcode plugin that outputs cached `LocalBusiness` and optional `WebApplication` JSON-LD structured data using the Google Places API, with zero front-end CSS or JavaScript.

---

## Features

- Outputs valid `LocalBusiness`, `PostalAddress`, `AggregateRating`, and `Review` JSON-LD in `wp_footer`
- Built-in transient caching (12 hours by default, configurable via `cache_hours`) so page loads stay fast
- Optional `WebApplication` schema output with customizable category, price, currency, and screenshot
- Automatic fallback to your theme's Custom Logo or Site Icon when `image` is omitted
- Clean shortcode attribute overrides for name, description, phone, image, and address fields
- Clean uninstall via `uninstall.php`

---

## Setup

Add your Google Places API key to `wp-config.php`:

```php
define( 'GOOGLE_PLACES_API_KEY', 'your-google-api-key-here' );
```

---

## Usage

### Basic Usage

```text
[google_review_schema place_id="YOUR_GOOGLE_PLACE_ID"]
```

### With Optional WebApplication Schema & Overrides

```text
[google_review_schema place_id="YOUR_GOOGLE_PLACE_ID" image="https://example.com/logo.png" cache_hours="24" webapp="true" app_category="BusinessApplication" price="0" currency="USD"]
```

### Shortcode Attributes

| Attribute | Required | Default | Description |
| :--- | :---: | :--- | :--- |
| `place_id` | Yes | `""` | Google Place ID for the business location |
| `name` | No | API value | Override business name |
| `description` | No | `""` | Custom description for schema output |
| `phone` | No | API value | Override telephone number |
| `image` | No | Custom Logo / Site Icon | Business image URL |
| `street` | No | API value | Street address override |
| `locality` | No | API value | City override |
| `region` | No | API value | State/province override |
| `postal` | No | API value | Postal/ZIP code override |
| `country` | No | API value | Country code override (e.g., `US`, `CA`, `GB`) |
| `min_rating` | No | `1` | Minimum star rating (`1`–`5`) for included reviews |
| `cache_hours` | No | `12` | Transient cache duration in hours (`0`–`168`) |
| `webapp` | No | `false` | Set to `true` to also output `WebApplication` schema |
| `app_category` | No | `BusinessApplication` | Schema.org `applicationCategory` for `WebApplication` |
| `price` | No | `0` | Offer price for `WebApplication` |
| `currency` | No | `USD` | ISO 4217 currency code for `WebApplication` |
| `screenshot` | No | `""` | Screenshot URL for `WebApplication` |

---

## Validation

Test the rendered JSON-LD with:
- [Google Rich Results Test](https://search.google.com/test/rich-results)
- [Schema.org Validator](https://validator.schema.org/)

---

## License

Licensed under the GPLv2 or later. See [LICENSE](LICENSE) for details.
