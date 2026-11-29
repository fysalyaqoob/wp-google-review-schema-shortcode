# Review Schema Shortcode for Google Places
by Faisal Yaqoob — [fysalyaqoob.com](https://www.fysalyaqoob.com/)

A lightweight WordPress shortcode plugin that adds Google reviews schema to your site. It pulls your rating, review count, and reviews from the Google Places API and outputs cached `LocalBusiness` and optional `WebApplication` JSON-LD structured data, so your business can show star ratings in search results. No front-end CSS or JavaScript.

![Review Schema Shortcode output](assets/screenshot.png)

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

## Example output

The shortcode prints nothing where you place it. It adds a JSON-LD block to the page footer. With a Place ID configured, the `LocalBusiness` block looks like this (values are illustrative):

```json
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Example Business",
  "url": "https://example.com/contact/",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "123 Main St",
    "addressLocality": "Austin",
    "addressRegion": "TX",
    "postalCode": "78701",
    "addressCountry": "US"
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": 4.8,
    "bestRating": 5,
    "worstRating": 1,
    "reviewCount": 127
  }
}
```

Real output also includes a `review` array built from the reviews Google returns.

---

## Validation

Test the rendered JSON-LD with:
- [Google Rich Results Test](https://search.google.com/test/rich-results)
- [Schema.org Validator](https://validator.schema.org/)

---

## Support and contributing

- **Questions and bug reports:** [open an issue](https://github.com/fysalyaqoob/wp-google-review-schema-shortcode/issues). Include the shortcode you used and your WordPress and PHP versions.
- **Contributing:** see [CONTRIBUTING.md](CONTRIBUTING.md). Pull requests are welcome; please run `php -l` on changed files first.
- **Custom WordPress and schema work:** [fysalyaqoob.com](https://www.fysalyaqoob.com/)

---

## License

Licensed under the GPLv2 or later. See [LICENSE](LICENSE) for details.
