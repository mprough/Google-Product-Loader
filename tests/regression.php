<?php
define("IS_ADMIN_FLAG", true);

$root = dirname(__DIR__);
$generator = file_get_contents($root . '/zc_plugins/MerchantFeedBuilder/v1.0.25/catalog/includes/classes/gpsfFeedGenerator.php');
$installer = file_get_contents($root . '/zc_plugins/MerchantFeedBuilder/v1.0.25/Installer/migrate.php');
$menuLanguage = file_get_contents($root . '/zc_plugins/MerchantFeedBuilder/v1.0.25/admin/includes/languages/english/extra_definitions/gpsf_admin_extra_definitions.php');
$productObserver = file_get_contents($root . '/zc_plugins/MerchantFeedBuilder/v1.0.25/admin/includes/classes/observers/auto.gpsfProductFields.php');
$storefrontHelper = file_get_contents($root . '/zc_plugins/MerchantFeedBuilder/v1.0.25/catalog/includes/functions/extra_functions/gpsf_country_of_origin.php');

require_once $root . '/zc_plugins/MerchantFeedBuilder/v1.0.25/catalog/includes/classes/gpsfFeedGenerator.php';
$writer = new gpsfTextWriter();
$writer->startElement('item');
$writer->startElement('g:product_detail');
$writer->writeElement('g:section_name', 'General');
$writer->writeElement('g:attribute_name', 'Country of origin');
$writer->writeElement('g:attribute_value', 'China');
$writer->endElement();
$writer->writeElement('g:video_link', 'https://youtu.be/example-one');
$writer->writeElement('g:video_link', 'https://example.com/example-two.mp4');
$writer->endElement();
$feedStream = fopen('php://temp', 'w+');
$writer->export($feedStream);
rewind($feedStream);
$feedOutput = stream_get_contents($feedStream);
fclose($feedStream);

define('DIR_FS_CATALOG', $root . '/');
define('CHARSET', 'UTF-8');
define('GPSF_PRODUCT_TYPE', 'default');
define('GPSF_DEFAULT_PRODUCT_TYPE', 'Toys &amp;amp; Games &amp;gt; Toys &gt; Québec');
define('GPSF_XML_SANITIZATION', 'false');
define('GPSF_INCLUDE_ADDITIONAL_IMAGES', 'false');
define('GPSF_EXPIRATION_DAYS', '0');
require_once $root . '/zc_plugins/MerchantFeedBuilder/v1.0.25/admin/includes/functions/extra_functions/gpsf_admin_functions.php';

class gpsfProductTypeTestGenerator extends gpsfFeedGenerator
{
    public function __construct($writer)
    {
        $this->xmlWriter = $writer;
        $this->identifiersList = '{brand}{link}{condition}{google_product_category}';
        $this->defaultGoogleProductCategory = false;
    }

    protected function getCategoryInfo($master_categories_id): array
    {
        return [['Catalog category'], [1]];
    }

    public function writeProduct(): void
    {
        $this->xmlWriter->startElement('item');
        $this->addUniversalAttributes(
            ['master_categories_id' => 1, 'products_model' => 'test-model'],
            'Test description',
            'https://example.com/image.png'
        );
        $this->xmlWriter->endElement();
    }
}

$expectedProductType = 'Toys & Games > Toys > Québec';
$adminField = gpsf_cfg_default_product_type(GPSF_DEFAULT_PRODUCT_TYPE, 'cfg_58');
$adminPlainField = gpsf_cfg_default_product_type($expectedProductType, 'cfg_58');
$xmlWriter = new XMLWriter();
$xmlWriter->openMemory();
$xmlWriter->startElement('feed');
$xmlWriter->writeAttribute('xmlns:g', 'http://base.google.com/ns/1.0');
(new gpsfProductTypeTestGenerator($xmlWriter))->writeProduct();
$xmlWriter->endElement();
$productTypeXml = simplexml_load_string($xmlWriter->outputMemory());

$textWriter = new gpsfTextWriter();
(new gpsfProductTypeTestGenerator($textWriter))->writeProduct();
$feedStream = fopen('php://temp', 'w+');
$textWriter->export($feedStream);
rewind($feedStream);
$headers = fgetcsv($feedStream, 0, "\t", '"', '');
$values = fgetcsv($feedStream, 0, "\t", '"', '');
fclose($feedStream);
$productTypeTxt = array_combine($headers, $values);

preg_match('/name="([^"]+)" value="([^"]*)"/', $adminField, $fieldParts);
parse_str(http_build_query([$fieldParts[1] => html_entity_decode($fieldParts[2], ENT_QUOTES, CHARSET)]), $posted);
$checks = [
    'Save All receives the expected value' => ($posted['configuration']['cfg_58'] ?? null) === $expectedProductType,
    'legacy single edit' => str_contains(gpsf_cfg_default_product_type('test'), 'name="configuration_value"'),
    'numeric field ID' => str_contains(gpsf_cfg_default_product_type('test', 58), 'name="configuration[58]"'),
    'already wrapped field' => gpsf_cfg_default_product_type($expectedProductType, 'configuration[cfg_58]') === $adminField,
    'included categories use category assignments' => str_contains($generator, 'gpsf_pc_include.categories_id IN'),
    'excluded categories use category assignments' => str_contains($generator, 'gpsf_pc_exclude.categories_id IN'),
    'master category is no longer the category filter' => !str_contains($generator, 'p.master_categories_id IN ('),
    'query exclusions are diagnosed' => str_contains($generator, 'Initial query exclusion - '),
    'release version is 1.0.25' => str_contains($installer, "RHS_GPSF_CURRENT_VERSION', '1.0.25"),
    'admin displays legacy and plain product types with one layer of HTML escaping' => $adminField === $adminPlainField
        && str_contains($adminField, 'name="configuration[cfg_58]" value="Toys &amp; Games &gt; Toys &gt; Québec"'),
    'XML product type parses as plain text' => (string)$productTypeXml->item->children('g', true)->product_type === $expectedProductType,
    'TXT product type exports as plain text' => $productTypeTxt['product_type'] === $expectedProductType,
    'country column is installed during upgrade' => str_contains($installer, "ADD COLUMN `products_country_of_origin` INT UNSIGNED NOT NULL DEFAULT 0"),
    'admin menus use the short label' => substr_count($menuLanguage, "'PRO-Webs Merchant Feed Builder'") === 2,
    'country of origin exports as product detail' => str_contains($generator, "startElement('g:product_detail')"),
    'country of origin has a store default' => str_contains($installer, "'GPSF_DEFAULT_COUNTRY_OF_ORIGIN'"),
    'country of origin display defaults off' => str_contains($installer, "'GPSF_DISPLAY_COUNTRY_OF_ORIGIN', 'false'"),
    'country of origin supports a per-product override' => str_contains($productObserver, "'products_country_of_origin'"),
    'country of origin helper exposes effective product data' => str_contains($storefrontHelper, 'function gpsf_get_product_country_of_origin'),
    'TXT country of origin is a structured product detail' => str_contains($feedOutput, 'product_detail')
        && str_contains($feedOutput, 'General:Country of origin:China'),
    'video link column is installed during upgrade' => str_contains($installer, "ADD COLUMN `products_video_link` TEXT NULL"),
    'video link supports a per-product field' => str_contains($productObserver, "'products_video_link'"),
    'generator emits repeated video links' => str_contains($generator, "writeElement('g:video_link'")
        && str_contains($generator, 'if ($written === 10)'),
    'TXT repeated video links are comma separated' => str_contains($feedOutput, 'video_link')
        && str_contains($feedOutput, 'https://youtu.be/example-one,https://example.com/example-two.mp4'),
];

define('TABLE_PRODUCTS', 'store_products');
define('TABLE_ADMIN_ACTIVITY_LOG', 'store_admin_activity_log');
function zen_db_input($value) { return $value; }
$sniffer = new class {
    public function field_exists($table, $name) { return $name !== 'new_field'; }
};
$db = new class {
    public function Execute($query) {
        if (str_contains($query, 'information_schema.COLUMNS')) {
            $comment = str_contains($query, "'owned_field'") ? 'PRO-Webs GPSF custom field' : '';
            return (object)['EOF' => false, 'fields' => ['field_origin' => $comment]];
        }
        $logged = str_contains($query, "page_accessed = 'gpsf_admin.php'")
            && str_contains($query, "'Installed custom Google feed product field legacy_field.'");
        return (object)['EOF' => !$logged];
    }
};
$checks['new custom fields are available'] = gpsf_column_available('new_field');
$checks['marked fields can be restored'] = gpsf_column_available('owned_field');
$checks['legacy fields require installation evidence'] = gpsf_column_available('legacy_field')
    && !gpsf_column_available('unknown_field');
$checks['invalid field names are refused'] = !gpsf_column_available('xml_feed')
    && !gpsf_column_available('bad-field');

require_once $root . '/zc_plugins/MerchantFeedBuilder/v1.0.25/admin/slots.php';
$slots = [1 => 'brand_name', 2 => '', 3 => 'style_code'];
$checks['duplicate refused'] = mfb_slot_error($slots, [2 => 'brand_name']) !== '';
$checks['move allowed'] = mfb_slot_error($slots, [1 => '', 2 => 'brand_name']) === '';
$checks['swap allowed'] = mfb_slot_error($slots, [1 => 'style_code', 3 => 'brand_name']) === '';
$checks['legacy duplicate can be resolved'] = mfb_slot_error([1 => 'brand_name', 2 => 'brand_name'], [2 => '']) === '';
$checks['new duplicates refused together'] = mfb_slot_error([], [1 => 'abc', 5 => 'abc']) !== '';
$_SESSION['language'] = 'no_such_translation';
$checks['missing translations fall back'] = mfb_translate('menu', ['BOX_GPSF' => 'Feed']) === ['BOX_GPSF' => 'Feed'];

$failed = false;
foreach ($checks as $description => $passed) {
    echo ($passed ? 'PASS' : 'FAIL') . ': ' . $description . PHP_EOL;
    $failed = $failed || !$passed;
}

exit($failed ? 1 : 0);
