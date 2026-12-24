<?php
// Exercise real plugin code with a minimal Zen Cart form and attribute fixture.
define('IS_ADMIN_FLAG', true);
define('CHARSET', 'UTF-8');
define('GPSF_XML_SANITIZATION', 'false');
define('PRODUCTS_OPTIONS_TYPE_TEXT', 1);
define('PRODUCTS_OPTIONS_TYPE_FILE', 4);
define('TABLE_PRODUCTS_ATTRIBUTES', 'attributes');
define('TABLE_PRODUCTS_OPTIONS', 'options');
define('TABLE_PRODUCTS_OPTIONS_VALUES', 'option_values');
define('TABLE_PRODUCTS', 'products');
$_SESSION['languages_id'] = 1;
set_error_handler(static function ($level, $message) { throw new ErrorException($message, 0, $level); });
function verify($ok, $reason) {
    if (!$ok) {
        throw new RuntimeException($reason);
    }
}
class base {}
function zen_draw_input_field($key, $value, $params) { return $value; }
function zen_db_perform($table, $data, $action, $where) { $GLOBALS['stored'] = $data; }
require dirname(__DIR__) . '/zc_plugins/MerchantFeedBuilder/v1.0.25/admin/includes/classes/observers/auto.gpsfProductFields.php';
require dirname(__DIR__) . '/zc_plugins/MerchantFeedBuilder/v1.0.25/catalog/includes/classes/gpsfFeedGenerator.php';
class EditorFixture extends zcObserverGpsfProductFields {
    public function __construct() {}
    protected function getInstalledFields() {
        return ['products_material' => $this->fieldDefinitions['products_material']];
    }
    public function roundTrip($original) {
        $inputs = [];
        $this->addProductInputs((object)['products_material' => $original], $inputs);
        $this->saveProductFields(['products_id' => 11]);
        return htmlspecialchars_decode($inputs[0]['input'], ENT_QUOTES);
    }
}
foreach (['', '0', 'Cotton & "Linen" > Silk', "Men's Black & White"] as $text) {
    $_POST['products_material'] = htmlspecialchars(htmlspecialchars($text, ENT_QUOTES), ENT_QUOTES);
    verify((new EditorFixture())->roundTrip('old') === $text && $stored['products_material'] === $text, 'Preview Back and Update must agree');
}
// The product object can carry the same invalid type as the submitted field.
foreach ([['bad'], [['nested']], new stdClass()] as $bad) {
    $_POST['products_material'] = $bad;
    unset($stored);
    verify((new EditorFixture())->roundTrip($bad) === '' && !isset($stored), 'Non-text field ignored');
    verify((new EditorFixture())->roundTrip('kept') === 'kept' && !isset($stored), 'Valid stored value preserved');
}
define('GPSF_MAX_PRODUCTS_TEXT', 'Maximale Artikel');
require dirname(__DIR__) . '/zc_plugins/MerchantFeedBuilder/v1.0.25/admin/includes/languages/english/gpsf_admin.php';
verify(GPSF_MAX_PRODUCTS_TEXT === 'Maximale Artikel' && GPSF_BUTTON_GENERATE_FEED === 'Generate Feed', 'Partial translation');
$db = new class {
    public function Execute($query) {
        $out = [];
        foreach ([['Adult Size','Large',0], ['Upload your pattern','TEXT',4], ['Material','TEXT',1],
                  ['Adult','Large',0], ['Adult','Yes',0], ['Colour choice','Green',0]] as [$name,$value,$type]) {
            $out[] = ['products_options_name'=>$name, 'products_options_values_name'=>$value, 'products_options_type'=>$type];
        }
        return $out;
    }
};
class MerchantFixture extends gpsfFeedGenerator {
    public function __construct() {
        $this->extensions = null;
        $this->attributeVariants = ['adult','size','pattern','material','colour'];
    }
    public function exercise() {
        foreach (['image','folder/image','folder/image.','.gif'] as $image) {
            $this->addProductsAdditionalImages($image);
        }
        verify($this->getProductsAttributes(1) === ['size'=>'large','adult'=>'yes','color'=>'green'], 'Incorrect option mapping');
        $title = $this->sanitizeXml("A\xffB");
        verify($title === "A\u{fffd}B", 'Broken UTF-8 was not replaced');
        $writer = new gpsfTextWriter();
        $writer->startElement('item');
        $writer->writeElement('g:title', $title);
        $writer->endElement();
        $fp = tmpfile();
        $writer->export($fp);
        rewind($fp);
        verify(str_contains(stream_get_contents($fp), $title), 'TXT export lost repaired title');
        fclose($fp);
    }
}
(new MerchantFixture())->exercise();
echo "Product round trip and feed checks passed.\n";
