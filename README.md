# PRO-Webs Merchant Feed Builder for Zen Cart v1.0.24

[Zen Cart Plugins Library, plugin 3093](https://www.zen-cart.com/plugins/pro-webs-merchant-feed-builder)

Build Google Merchant Center XML and TXT feeds from your Zen Cart catalog. This is the in-place successor to Google Product Search Feeder II (Reimagined), previously distributed as Google Product Loader. It retains the original feeder's credits and GPL license.

## Upgrading an existing store

Do not uninstall the old feeder or run uninstall.sql. Back up your store, then follow the installation steps below. Your existing configuration, access key, product fields, feed directory, file names, cron jobs and Merchant Center fetch URLs stay in place. The admin menus change to PRO-Webs Merchant Feed Builder. Existing calls to gpsf_main_controller.php continue to work.

### Upgrading from GPSF II v1.1.0

Compare the following files against the previous GPSF II package before upgrading. Back up and move aside only copies installed by that feeder. Keep shared or customized files until you have checked their other dependencies. Replace YOUR_ADMIN with your actual admin directory.

- `YOUR_ADMIN/copy_google_search_configuration.php`
- `YOUR_ADMIN/includes/languages/english/lang.gpsf_admin.php`
- `YOUR_ADMIN/includes/languages/english/extra_definitions/lang.gpsf_admin_extra_definitions.php`
- `YOUR_ADMIN/includes/functions/extra_functions/zen_config.php`
- `includes/functions/extra_functions/zen_config.php`
- `includes/languages/english/lang.gpsf_main_controller.php`

## Find a setting

Open **Configuration > PRO-Webs Merchant Feed Builder**. Start with Essentials, choose a topic or search all settings by name or configuration key. Select Help beside a setting for guidance on Save All pages. Switching topics keeps pending edits. Use the native Save All button before leaving. On older stores, use the normal single-setting editor. Without JavaScript, the original Zen Cart controls remain available.

## Compatibility

Zen Cart 2.0.0 through 2.2.3. Use a PHP version compatible with your store. Zen Cart 2.2.0 and 2.3.0 were tested as alpha builds only. PHP 8.6 testing is for forward compatibility. Zen Cart 1.5.x is outside the supported range. In particular, 1.5.6 does not provide the product editor hooks needed for these fields.

New installs and upgrades with an empty Security Key receive a random 32-character key. Existing nonblank keys are retained. Confirm the key under Configuration and update scheduled requests that previously omitted it. Use HTTPS. Keep keys out of shared logs and screenshots. A blank key disables generation. Zen Cart can reject keys longer than 43 characters.

## Features

- Google RSS/XML or tab-delimited TXT feeds
- Dynamic TXT columns, including attributes supplied by feed extensions
- Per-product or store-wide Google product categories
- Product shipping weight with a configurable packaging increase
- A configurable default weight for products whose catalog weight is empty or zero
- Optional database and admin product fields for `material`, `age_group`, `color`, and `gender`
- Store-wide and optional per-product country of origin with Google `product_detail` export
- Automatically installed per-product Google `video_link` field with support for up to 10 videos
- Five installable custom product fields with matching database and feed column names
- Server-side feed heartbeat with product counts, progress, memory use, and failure reporting
- Gzip compression, scheduled generation, language selection, and existing GPSF extension support

## Installation and upgrade

1. **Back up the complete store database and files before installing or upgrading.** Verify that the backup can be restored.
2. Rename the package's `YOUR_ADMIN` directory to match the store's admin directory.
3. Upload the renamed admin folder, includes, feed and gpsf_main_controller.php to the store root. Keep docs, extras, README and LICENSE off the web server. Make sure both the catalog-side generator files and admin files are updated.
4. Sign out of Zen Cart admin, then sign back in. The feeder's non-destructive database upgrade runs during admin initialization.
5. Open **Configuration > PRO-Webs Merchant Feed Builder** and confirm that the installed Merchant Feed Builder version is `1.0.24`.

The database retains the original `Google Product Search Feeder II` configuration-group identity for upgrade and rollback compatibility. The admin menus use the `PRO-Webs Merchant Feed Builder` label.

When upgrading, do not copy only the admin files. Feed generation runs from catalog-side files such as `includes/classes/gpsfFeedGenerator.php`, so an incomplete upload can show the new version in admin while continuing to generate an older feed.

The country-of-origin and video-link product columns are created automatically during installation or upgrade. Other optional product columns described below use their individual installation controls. Back up the database before installing or upgrading.

## Admin locations

- **Configuration > PRO-Webs Merchant Feed Builder**: feeder settings and optional-field installation
- **Tools > PRO-Webs Merchant Feed Builder**: generate, inspect, and manage feeds
- **Catalog > Categories/Products**: edit installed per-product Google fields

For a complete table of every option, default, configuration key, and instruction, see the [Configuration settings reference](docs/configuration-settings.md).

## Feed formats

Set **Feed Output Format** to either:

- **XML**: the traditional Google RSS/XML feed
- **TXT**: a UTF-8, tab-delimited Google product feed with a header row

TXT generation discovers the attributes actually emitted by the products and writes only columns that contain at least one value. This also preserves attributes added by compatible feeder extensions. Repeated values are comma-delimited, and structured values use colon-delimited subfields in accordance with Google text-feed conventions.

The selected format controls the output filename and compressed filename. For example, a TXT feed is written as `feed/store_products_en.txt`, or `feed/store_products_en.txt.gz` when compression is enabled.

Because TXT headers are dynamic, a field such as `color` is intentionally absent when every generated product has an empty color value.

## Google product category

Category selection uses this precedence:

1. A Google product category already supplied for the product by the feeder's attribute or extension processing
2. The value in the configured products-table column, when enabled and non-empty
3. The store-wide default Google product category

To use a database value, enable **Use Product Category Column**. The **Product Category Column** control checks specifically for `products_google_product_category`: it shows **Install standard column** when that column is missing and **Installed** when it exists and is selected. Installing the standard column also adds **Google Product Category** to the normal admin product entry/edit page. Alternatively, enter and save the name of another existing products-table column; the feeder uses that custom column but does not add or manage its admin product-entry field. If a product has no value in the selected column, the configured default is used.

## Shipping weight

The feeder chooses a base weight and then applies the packaging increase:

```text
base weight = positive products_weight, otherwise Default Shipping Weight
shipping_weight = base weight * (1 + Shipping Weight Increase Percentage / 100)
```

The percentage defaults to `3`, adding 3% to the selected base weight. The default weight is useful for stores whose products do not have catalog weights. If neither the product weight nor the configured default weight is positive, `shipping_weight` is omitted from that product.

The generated value uses the store's configured weight unit. These settings affect only the Merchant Center feed value; they do not change Zen Cart's checkout or shipping-rate calculations.

## Shipping rate coverage

When **Shipping Data Source** uses a calculated Zen Cart method, **Shipping Rate Applies to Country** and **Shipping Rate Applies to Region** identify the customer delivery area attached to the exported `shipping` rate. They do not identify the store or warehouse origin and do not affect the rate calculation.

The country selector displays a readable name and Zen Cart three-letter code, such as `United States (USA)`. The feed converts the selected country to the two-letter code required by Google. Region is optional and exports the `region` sub-attribute, so enter an ISO 3166-2 subdivision code without the country prefix, such as `GA` for Georgia. Do not enter a postal code in the region setting. Google supports region targeting only for specified countries; review the [Google shipping attribute specification](https://support.google.com/merchants/answer/6324484?hl=en) before using it.

## Optional product fields

Reimagined Release v1.0.3 and later can add four independent fields to the products table and Zen Cart admin product editor. In **Configuration > PRO-Webs Merchant Feed Builder**, click the individual **Install** control for each field the store needs.

| Feed attribute | Products-table column | Database type | Admin input |
| --- | --- | --- | --- |
| `material` | `products_material` | `VARCHAR(255)` | Text |
| `age_group` | `products_age_group` | `VARCHAR(32)` | `newborn`, `infant`, `toddler`, `kids`, or `adult` |
| `color` | `products_color` | `VARCHAR(255)` | Text |
| `gender` | `products_gender` | `VARCHAR(16)` | `male`, `female`, or `unisex` |

Each Install action uses a fixed allowlist and an admin security token, and adds only its selected column. It does not remove or overwrite existing product data. Once installed, the field appears on the normal admin product entry/edit page.

Only non-empty values are exported. A value already provided by product attributes or a feeder extension takes precedence over the database field. Stores can therefore install and use only the fields relevant to their inventory.

### Country of origin

Set **Default Country of Origin** to provide a store-wide fallback. The country selector is installed automatically on the normal admin product editor. **Use store default** inherits the configured fallback; selecting another country overrides it for that product. When neither value is set, country of origin is omitted.

The feeder exports the effective value through Google's supported `product_detail` attribute as `General:Country of origin:Country name`. It does not create an unsupported `country_of_origin` feed column. The catalog helper `gpsf_get_product_country_of_origin()` exposes the same effective value to structured-data integrations.

**Display Country of Origin on Product Page** defaults to `false`. Set it to `true` only when the product description or template does not already display the information. When enabled, the plugin appends a visible line to the product description area.

### Product videos

The automatically installed `products_video_link` field appears as **Google Feed Video Links** on the normal admin product editor. Enter up to 10 product-specific URLs, one per line or separated by commas. Empty product fields are omitted from the feed. There is no store-wide default because Google requires each submitted video to represent the product.

YouTube URLs and direct links to supported video files can be used. A link from another video host must point to the raw video file rather than a webpage containing a player. Google requires public, stable and crawlable URLs; videos between 6 and 240 seconds; a maximum file size of 500 MB; at least 720p resolution; and a 9:16, 16:9 or 1:1 aspect ratio. See Google's [video link specification](https://support.google.com/merchants/answer/15216925?hl=en).

XML feeds repeat `<g:video_link>` for each URL. TXT feeds place the URLs in the `video_link` column separated by commas.

### Configurable custom product fields

To reuse a field, clear the old slot and save. Enter the same name in any empty slot and save again. New custom columns carry an ownership marker that survives uninstall and reinstall. For older columns, the feeder checks the original installation entry in the Zen Cart admin activity log. If the log has been purged and ownership cannot be verified, use a new column and have your developer migrate the data after a backup. Unrelated product columns remain protected.

Reimagined Release v1.0.5 and later provide five blank custom product-field slots. Enter a lowercase database and feed column name with no spaces, such as `vehicle_type`, and click **Install**. The installer creates that exact column in the products table, adds a **Google Feed Vehicle Type** entry to the admin product page, and exports populated values under the `vehicle_type` feed heading. Blank slots and blank product values are not exported.

Column names must begin with a lowercase letter, must not begin with `xml`, and may contain lowercase letters, numbers, and underscores. The maximum length is 64 characters. Use only a column name supported by the service receiving the feed. Google campaign labels can be installed with the names `custom_label_0` through `custom_label_4`.

**Back up the database before clicking Install.** Installing a custom field changes the products-table structure. To stop using a custom field, edit its configuration setting, empty the field, and save it blank. This disables its admin input and feed export, but it **does not remove the database column or delete any product data stored in that column**. The feeder deliberately provides no column-removal control because automatic removal could permanently destroy product data.

Uninstalling the feeder also leaves optional and custom products-table columns and their data intact. Removing a database column permanently requires a separate, deliberate database-schema change outside this plugin. Make and verify a complete database backup before performing any manual schema removal.

## Generating a feed

Open **Tools > PRO-Webs Merchant Feed Builder** to run a feed manually or find **Cron URL**. For a scheduled run, use the quoted HTTPS URL from the command shown for your language. A standard cPanel command looks like this.

```sh
/usr/bin/wget -q -O /dev/null 'https://www.example.com/gpsf_main_controller.php?key=YOUR_KEY'
```

Use the store's actual hostname, catalog path and **Security Key**. Keep the single quotes around the entire URL so the shell passes parameters such as `&language=en` to the feeder. The examples below include the optional product feed parameter `feed=fy_un_tp`. Keep your existing parameters if your URL already works in a browser. Keep the key private and redact it from support requests and screenshots.

### Running cron jobs behind Cloudflare

**The feed works in a browser, but the scheduled feed stays out of date.** A browser can pass a Cloudflare challenge that `wget` or `curl` cannot. Check the response from the hosting account before changing your schedule or firewall rules.

#### 1. Confirm the challenge

Run this in **cPanel > Terminal** as the store owner. Replace the example URL with your Cron URL. This is a real feed request, so wait for any active run to finish first.

```sh
/usr/bin/curl -sS -D - -o /dev/null 'https://www.example.com/gpsf_main_controller.php?feed=fy_un_tp&key=YOUR_KEY' | grep -Ei '^(HTTP/|cf-mitigated:|cf-ray:)'
```

- **`403 Forbidden` with `cf-mitigated: challenge`** confirms a [Cloudflare challenge](https://developers.cloudflare.com/cloudflare-challenges/challenge-types/challenge-pages/detect-response/). Keep the `cf-ray` value if you need to look up the request in Cloudflare Security Events.
- **`403` alone** can have other causes. Check the server logs and Cloudflare events for that request.
- **`200 OK`** only confirms an HTTP response. Check the feed file's modification time and the generator output. If the feed updates manually, check the saved cron command, schedule and server time zone.

#### 2. Find the store's origin IP

For a cron job running on the store's own server, [curl --resolve](https://everything.curl.dev/usingcurl/connections/name.html) can send this one request directly to the web server. The URL hostname still selects the store and curl still verifies its HTTPS certificate. Public DNS and Cloudflare protection for visitors stay unchanged.

Ask your host for the IP assigned to the store's HTTPS site. With root access on a cPanel server, you can also run this command using the domain listed in WHM.

```sh
/usr/local/cpanel/bin/whmapi1 domainuserdata domain=example.com | grep 'ip:'
```

Use the assigned `ip` value in place of `192.0.2.10` below. Public DNS for a proxied domain returns Cloudflare addresses. Guessing `127.0.0.1` can reach a different site and cause a certificate mismatch.

#### 3. Test the direct connection

In **cPanel > Terminal**, replace `www.example.com` in both places with the exact hostname in the Cron URL. Keep any store subdirectory in the URL.

```sh
/usr/bin/curl -fsS --resolve www.example.com:443:192.0.2.10 'https://www.example.com/gpsf_main_controller.php?feed=fy_un_tp&key=YOUR_KEY' | sed -n '1,12p'
```

If you are testing from a root terminal instead, run the same test as the store owner. Replace `CPANEL_USER` with the account username. Use this form only for the manual test.

```sh
runuser -u CPANEL_USER -- /usr/bin/curl -fsS --resolve www.example.com:443:192.0.2.10 'https://www.example.com/gpsf_main_controller.php?feed=fy_un_tp&key=YOUR_KEY' | sed -n '1,12p'
```

Look for **Product Feed Complete**, check the product counts and confirm that the output file was updated. If curl reports error 60, verify the IP, hostname and certificate with your host. Keep certificate verification enabled. If the origin only accepts Cloudflare traffic, ask your host about a local HTTPS route before changing the job.

#### 4. Save and verify the cPanel job

After the test succeeds, edit the existing entry under **cPanel > Cron Jobs**. Keep the schedule and replace only the **Command** field with one line.

```sh
umask 077 && /usr/bin/curl -fsS --resolve www.example.com:443:192.0.2.10 'https://www.example.com/gpsf_main_controller.php?feed=fy_un_tp&key=YOUR_KEY' > "$HOME/gpsf-last-run.log" 2>&1
```

The job replaces `gpsf-last-run.log` in the account's home directory on each run. Use a separate log name for each feed or language. After the next scheduled run, check the log for **Product Feed Complete** and confirm the feed timestamp advanced. If the log is missing or unchanged, check the schedule, account permissions and cron service with your host.

**After a server move or IP change**, verify the origin IP, update `--resolve` in each affected job and repeat the terminal test. Leave the public feed URL in Merchant Center unchanged.

### Feed heartbeat and large stores

Reimagined Release v1.0.4 writes a server-side heartbeat while a feed runs. The admin tool polls that heartbeat independently from the original generation request and displays the current stage, products scanned, products written, products skipped, total products, completion percentage, memory use, elapsed time, and age of the last heartbeat.

The heartbeat is updated at least every five seconds while products are being processed, while a TXT spool is written to the final file, and during gzip compression. If the browser request times out but PHP continues running, the status monitor continues polling. A run is marked unresponsive when no heartbeat is received for more than two minutes. Check the PHP logs before starting another feed when that warning appears.

Heartbeat data is stored in a hidden status file beside the configured feed output. Successful and failed runs retain their final status for inspection. Gzip compression is streamed in chunks so a large completed feed is not loaded into PHP memory all at once.

## Uninstall

Stop scheduled runs and wait for active feeds to finish. Back up the database and files. Remove the files below first, starting with the admin auto-loader and installer to prevent automatic reinstallation. Replace YOUR_ADMIN with your actual admin folder. Remove the optional copy tool from wherever it was installed. Keep shared files used by another installation and never remove entire store directories.

- `YOUR_ADMIN/gpsf_admin.php`
- `YOUR_ADMIN/includes/auto_loaders/config.gpsf_admin.php`
- `YOUR_ADMIN/includes/classes/observers/auto.gpsfProductFields.php`
- `YOUR_ADMIN/includes/extra_datafiles/gpsf_admin_filenames.php`
- `YOUR_ADMIN/includes/functions/extra_functions/gpsf_admin_bootstrap.php`
- `YOUR_ADMIN/includes/functions/extra_functions/gpsf_admin_functions.php`
- `YOUR_ADMIN/includes/functions/extra_functions/zen_cfg_read_only.php`
- `YOUR_ADMIN/includes/init_includes/init_gpsf_admin.php`
- `YOUR_ADMIN/includes/javascript/configuration_gpsf.php`
- `YOUR_ADMIN/includes/languages/english/extra_definitions/gpsf_admin_extra_definitions.php`
- `YOUR_ADMIN/includes/languages/english/gpsf_admin.php`
- `extras/copy_google_search_configuration.php`
- `feed/google/index.html`
- `feed/index.html`
- `gpsf_main_controller.php`
- `includes/classes/gpsf/gpsfBase.php`
- `includes/classes/gpsfFeedGenerator.php`
- `includes/functions/extra_functions/gpsf_country_of_origin.php`
- `includes/functions/extra_functions/gpsf_product_type.php`
- `includes/languages/english/gpsf_main_controller.php`
- `includes/modules/pages/product_info/jscript_gpsf_country_of_origin.php`
- `YOUR_ADMIN/images/gpsf-pro-webs.webp`

Remove generated XML, TXT, gzip, lock and hidden status files belonging to this feed from the configured output directory. Then run docs/gpsf/uninstall.sql using Tools > Install SQL Patches. When running SQL directly, apply your table prefix first. Sign back in and confirm both menu entries and the settings are gone. Product columns and their data are intentionally retained.

## Version history

### PRO-Webs Merchant Feed Builder v1.0.24, 2026-12-23

Added English fallback for missing Tools page labels and preserved translated menu names. Improved product form handling for malformed field values. Restored reuse of verified custom columns without deleting their product data.

### PRO-Webs Merchant Feed Builder v1.0.23, 2026-12-23

Preserve product fields through Preview, Back and Update. Avoid unrelated additional images when the main image has no extension. Distinguish Adult Size from adult content and skip text and file options. Reject existing product columns when saving a new custom field. Handle damaged product text and report feed failures without replacing the last good file.

### PRO-Webs Merchant Feed Builder v1.0.22, 2026-12-22

Secured feed deletion and generator access. Fixed repeated product edits, category encoding, country display, starting offsets, image selection, attribute matching, multilingual titles, excluded manufacturers and missing model IDs. Feeds are staged before publication. Compression retains the plain file. Updated support links and removal instructions.

### PRO-Webs Merchant Feed Builder v1.0.21, 2026-12-21

- Added the PRO-Webs logo and helpdesk button to Tools and Configuration.

### PRO-Webs Merchant Feed Builder v1.0.20, 2026-12-21

- Reorganized Tools, removed markup from setting names and retired the legacy version marker. Progress checks now return JSON without HTML.

### PRO-Webs Merchant Feed Builder v1.0.19, 2026-12-21

- Introduce the new name, topic navigation, settings search and expandable help. Upgrade without changing cron jobs or saved settings.
- Fix Default Product Type so Save All stores the value on Zen Cart 2.2.3. Preserve single-setting editing and existing XML, TXT and cron behavior.

### Reimagined Release v1.0.18, 2026-12-09

- Fixed the Default Product Type field so existing HTML-encoded values display as plain text in admin.
- Fixed default product type export in XML and TXT feeds.

### Reimagined Release v1.0.17, 2026-09-22

- Automatically installs a per-product `products_video_link` field
- Adds a multiline Google Feed Video Links input to the normal admin product editor
- Exports up to 10 valid product-specific URLs through Google's `video_link` attribute in XML and TXT feeds
- Omits `video_link` when a product has no video and provides no store-wide default

### Reimagined Release v1.0.16, 2026-09-22

- Automatically installs the country-of-origin product column during installation or upgrade
- Ensures the country selector appears on the normal admin product page without a separate field-install action
- Keeps the optional storefront country display disabled by default

### Reimagined Release v1.0.15, 2026-09-22

- Added a store-wide default country of origin and an optional installed per-product country selector.
- Added Google Merchant Center `product_detail` export for the effective country of origin in XML and TXT feeds.
- Added a reusable catalog helper for product structured-data integrations.
- Added an optional product-page country-of-origin line, disabled by default.
- Added runtime admin-menu self-repair and PHP 8.0 through 8.5 GitHub Actions checks.

### Reimagined Release v1.0.14, 2026-08-29

- Fixed category filters so they check all actual product-category assignments rather than only `master_categories_id`.
- Added initial-query exclusion diagnostics for active products that never reach normal feed processing.
- Normalized category and manufacturer configuration ID lists before adding them to SQL.
- Shortened the Zen Cart admin menu labels to **PRO-Webs Merchant Feed Builder** and updated the project name.

### Reimagined Release v1.0.13, 2026-08-24

- Added one-click installation and installed-status detection for the standard `products_google_product_category` column
- Retained the option to enter and use another existing products-table column
- Added the standard installed category column to the normal admin product entry/edit page without managing user-supplied custom columns

### Reimagined Release v1.0.12, 2026-08-19

- Clarified that shipping country and region are used only when Shipping Data Source is a calculated Zen Cart shipping method
- Retained the separate instruction that Shipping Zone ID is used only with the `zones` method

### Reimagined Release v1.0.11, 2026-08-19

- Renamed shipping country and region settings to state that they identify where the exported rate applies
- Clarified that those settings do not define the shipping origin and do not affect rate calculation
- Corrected the region instructions to require an ISO 3166-2 subdivision code instead of a postal code
- Changed the country selector from a wall of three-letter codes to readable country names with codes, such as `United States (USA)`
- Continues to export the required two-letter country code in the feed

### Reimagined Release v1.0.10, 2026-08-19

- Removed the read-only section records because Zen Cart displayed them as editable configuration entries
- Replaced section records with bold, numbered group mastheads attached to real setting labels, preserving logical grouping without creating false controls
- Automatically removes all `GPSF_SECTION_*` records created by Reimagined Release v1.0.9
- Preserves every configured feeder value

### Reimagined Release v1.0.9, 2026-08-19

- Reorganized the admin configuration page into 13 numbered sections
- Reordered every configuration setting into its related section without changing saved values
- Rewrote configuration labels and instructions to explain defaults, dependencies, formats, and effects
- Distinguished `product_weight` from independently generated `shipping_weight`
- Added database-backup warnings to every optional and custom product-field installer
- Clarified partial-feed offsets, include/exclude precedence, server-limit overrides, feed paths, compression, tax, shipping, images, and debugging

### Reimagined Release v1.0.8, 2026-08-19

- Added prominent database-backup warnings to installation and custom-field instructions
- Documented that clearing and saving a custom-field slot disables its use without removing the database column or its product data
- Updated existing custom-field configuration descriptions with the same data-safety warnings

### Reimagined Release v1.0.7, 2026-08-19

- Clarified that custom database and feed column names cannot contain spaces
- Updated existing custom-field configuration descriptions during upgrade
- Corrected double-encoded Install URLs so custom columns are created instead of opening the feeder launcher

### Reimagined Release v1.0.6, 2026-08-19

- Corrected custom-field controls to resolve Zen Cart's numeric configuration-record identifier before validating the selected slot
- Restored the column-name text input and Install button for all five custom slots

### Reimagined Release v1.0.5, 2026-08-19

- Added five blank, independently installable custom product-field slots
- Added validated one-click products-table column creation from the configuration page
- Added automatically labeled inputs to the admin product editor
- Added conditional TXT and XML export using the configured database column as the feed attribute name
- Preserved installed custom columns and their product data during uninstall and configuration changes

### Reimagined Release v1.0.4, 2026-08-19

- Added server-side heartbeat status for browser and cron feed generation
- Added scanned, written, skipped, total, percentage, memory, elapsed-time, and current-stage reporting
- Added independent admin polling that continues after the original browser request ends
- Added failed and unresponsive run reporting
- Refreshed lock timestamps while a feed is active and changed file locking to non-blocking mode
- Streamed gzip compression in one-megabyte chunks to reduce memory use on large feeds

### Reimagined Release v1.0.3, 2026-08-19

- Added Zen Cart 2.2.2 and PHP 8.5 compatibility
- Added independent installation controls for `material`, `age_group`, `color`, and `gender`
- Added the corresponding products-table columns and Zen Cart admin product-editor inputs
- Added the installed database values to XML and TXT feeds when populated
- Preserved higher-priority values supplied by product attributes or feed extensions

### Reimagined Release v1.0.2

- Added **Default Shipping Weight** for products with no positive catalog weight
- Applied the configured percentage increase after selecting either the product weight or default weight
- Omitted `shipping_weight` when no positive base weight exists

### Reimagined Release v1.0.1

- Added `shipping_weight` based on product weight plus a configurable percentage increase, defaulting to 3%
- Added a configurable products-table column for per-product Google product categories
- Added fallback to the store-wide default category when the product column is empty

### Reimagined Release v1.0.0

- Added tab-delimited TXT feed output alongside XML
- Added dynamic TXT headers and support for extension-provided attributes
- Added text-feed serialization for repeated and structured values
- Updated filenames, gzip output, and feed locking for the selected format

### Upstream foundation: Google Product Search Feeder II v1.0.5

- The reimagined release began with the upstream v1.0.5 codebase
- Earlier upstream history remains available from the original project and support resources

## Documentation and support

- [GPSF Wiki](https://github.com/lat9/gpsf/wiki)
- [Google Merchant Center product data specification](https://support.google.com/merchants/answer/6324350?hl=en&ref_topic=6324338)
- [Zen Cart support thread](https://www.zen-cart.com/threads/207581)
- [Zen Cart plugin download](https://www.zen-cart.com/plugins/pro-webs-merchant-feed-builder)

For free support and bug reports, use the [support thread](https://www.zen-cart.com/threads/207581). Report security concerns privately through the [PRO-Webs helpdesk](https://prowebsinc.zohodesk.com/portal/en/newticket). Free distribution is provided without warranty. Installation, configuration and customization are not included.

## Credits

- Original Google Merchant Center Feeder by Numinix
- Red Headed Stepchild of Zen Cart® Google Product Search Feeder II update by lat9, with contributions from torvista, proseLA and other community members
- Reimagined Releases v1.0.0-v1.0.24 developed by [PRO-Webs, Inc.](https://PRO-Webs.net), Melanie Prough

Zen Cart&reg; is a registered trademark of Zen Ventures, LLC. Google and Google Merchant Center are trademarks of Google LLC.
