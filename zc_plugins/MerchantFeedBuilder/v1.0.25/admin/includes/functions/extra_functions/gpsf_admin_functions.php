<?php
if (!defined('IS_ADMIN_FLAG')) {
    http_response_code(403);
    exit;
}
// -----
// Red Headed Stepchild of Zen Cart® Google Product Search Feeder II, admin tool.
// Copyright 2023-2026, https://vinosdefrutastropicales.com
// Modifications Copyright 2026 PRO-Webs, Inc. (Melanie Prough), https://PRO-Webs.net
//
// Last updated: Reimagined Release v1.0.19
//
/**
 * Based on:
 *
 * @package google product search feeder
 * @copyright Copyright 2003-2006 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: google_product_search_functions.php 5 2011-11-17 11:19:31Z numinix $
 */
require_once dirname(__DIR__, 4) . '/catalog/includes/functions/extra_functions/gpsf_product_type.php';

function gpsf_cfg_default_product_type($value, $key = ''): string
{
    // Save All passes cfg_ID. Single-setting editors omit the key.
    $name = $key === '' ? 'configuration_value' : (preg_match('/^(?:cfg_)?[0-9]+$/D', (string)$key) ? "configuration[$key]" : $key);
    return '<input type="text" name="' . htmlspecialchars($name, ENT_QUOTES, CHARSET)
        . '" value="' . htmlspecialchars(gpsf_decode_product_type($value), ENT_QUOTES | ENT_SUBSTITUTE, CHARSET)
        . '" class="form-control">';
}

function gpsf_cfg_pull_down_currencies($currencies_id, $key = ''): string
{
    global $db;

    $name = (($key !== '') ? "configuration[$key]" : 'configuration_value');
    $currencies = $db->Execute(
        'SELECT code
           FROM '. TABLE_CURRENCIES . '
          ORDER BY code ASC'
    );
    $currencies_array = [];
    foreach ($currencies as $next_currency) {
        $currencies_array[] = [
            'id' => $next_currency['code'],
            'text' => $next_currency['code'],
        ];
    }
    return zen_draw_pull_down_menu($name, $currencies_array, $currencies_id);
}

function gpsf_cfg_pull_down_country_iso3_list($countries_id, $key = ''): string
{
    global $db;

    $name = (($key !== '') ? "configuration[$key]" : 'configuration_value');
    $countries = $db->Execute(
        'SELECT countries_id, countries_name, countries_iso_code_3
           FROM ' . TABLE_COUNTRIES . '
          ORDER BY countries_name ASC'
    );
    $countries_array = [];
    foreach ($countries as $next_country) {
        $countries_array[] = [
            'id' => $next_country['countries_id'],
            'text' => $next_country['countries_name'] . ' (' . $next_country['countries_iso_code_3'] . ')',
        ];
    }
    return zen_draw_pull_down_menu($name, $countries_array, $countries_id);
}

function gpsf_cfg_pull_down_country_of_origin($countries_id, $key = ''): string
{
    global $db;

    $name = (($key !== '') ? "configuration[$key]" : 'configuration_value');
    $countries = $db->Execute(
        'SELECT countries_id, countries_name, countries_iso_code_2
           FROM ' . TABLE_COUNTRIES . '
          ORDER BY countries_name ASC'
    );
    $countriesArray = [
        [
            'id' => 0,
            'text' => '-- Not specified --',
        ],
    ];
    foreach ($countries as $nextCountry) {
        $countriesArray[] = [
            'id' => (int)$nextCountry['countries_id'],
            'text' => $nextCountry['countries_name'] . ' (' . $nextCountry['countries_iso_code_2'] . ')',
        ];
    }

    return zen_draw_pull_down_menu($name, $countriesArray, (int)$countries_id);
}

function gpsf_product_field_install_control($column, $key = ''): string
{
    global $sniffer;

    $allowedColumns = [
        'products_material' => 'material',
        'products_age_group' => 'age_group',
        'products_color' => 'color',
        'products_gender' => 'gender',
        'products_country_of_origin' => 'country_of_origin',
        'products_video_link' => 'video_link',
    ];
    $name = ($key !== '') ? "configuration[$key]" : 'configuration_value';
    $control = zen_draw_hidden_field($name, $column);
    if (!isset($allowedColumns[$column])) {
        return $control . '<span class="text-danger">Invalid field configuration</span>';
    }
    if ($sniffer->field_exists(TABLE_PRODUCTS, $column)) {
        return $control . '<span class="label label-success">Installed</span>';
    }

    $parameters = http_build_query(
        [
            'action' => 'install_product_field',
            'field' => $allowedColumns[$column],
            'gID' => (int)($_GET['gID'] ?? 0),
            'securityToken' => $_SESSION['securityToken'],
        ]
    );
    return $control . '<a class="btn btn-primary btn-sm" href="' . zen_href_link(FILENAME_GPSF_ADMIN, $parameters) . '">Install</a>';
}

function gpsf_product_category_column_control($column, $key = ''): string
{
    global $sniffer;

    $standardColumn = 'products_google_product_category';
    $standardExists = $sniffer->field_exists(TABLE_PRODUCTS, $standardColumn);
    $column = trim((string)$column);
    $name = ($key !== '') ? "configuration[$key]" : 'configuration_value';
    $control = zen_draw_input_field(
        $name,
        $column,
        'maxlength="64" pattern="[a-z][a-z0-9_]{0,63}" placeholder="' . $standardColumn . '"'
    );

    if ($column === $standardColumn && $standardExists) {
        return $control . ' <span class="label label-success">Installed</span>';
    }

    $columnIsValid = preg_match('/^[a-z][a-z0-9_]{0,63}$/', $column) === 1;
    if ($column !== '' && $column !== $standardColumn) {
        if ($columnIsValid && $sniffer->field_exists(TABLE_PRODUCTS, $column)) {
            $control .= ' <span class="label label-info">Using existing custom column</span>';
        } else {
            $control .= ' <span class="label label-warning">Column not found</span>';
        }
    }

    $parameters = http_build_query(
        [
            'action' => 'install_product_field',
            'field' => 'product_category',
            'gID' => (int)($_GET['gID'] ?? 0),
            'securityToken' => $_SESSION['securityToken'],
        ]
    );
    $buttonLabel = $standardExists ? 'Use standard column' : 'Install standard column';

    return $control . ' <a class="btn btn-primary btn-sm" href="' .
        zen_href_link(FILENAME_GPSF_ADMIN, $parameters) .
        '">' . $buttonLabel . '</a>';
}

// Reuse only fields we created. Column comments survive slot changes and uninstall.
function gpsf_column_available(string $column): bool
{
    global $db, $sniffer;
    if (!preg_match('/^[a-z][a-z0-9_]{0,63}$/D', $column) || str_starts_with($column, 'xml')) {
        return false;
    }
    if (!$sniffer->field_exists(TABLE_PRODUCTS, $column)) {
        return true;
    }

    $metadata = $db->Execute(
        "SELECT COLUMN_COMMENT AS field_origin FROM information_schema.COLUMNS
          WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '" . zen_db_input(TABLE_PRODUCTS) . "'
            AND COLUMN_NAME = '$column' AND DATA_TYPE = 'varchar'
            AND CHARACTER_MAXIMUM_LENGTH = 255 AND IS_NULLABLE = 'NO'
            AND EXTRA = '' LIMIT 1"
    );
    if ($metadata->EOF) {
        return false;
    }
    $origin = $metadata->fields['field_origin'];
    if ($origin !== '' || !defined('TABLE_ADMIN_ACTIVITY_LOG')) {
        return $origin === 'PRO-Webs GPSF custom field';
    }

    // Older installers logged the exact field name when adding a column.
    $creation = $db->Execute(
        "SELECT log_id FROM " . TABLE_ADMIN_ACTIVITY_LOG . "
          WHERE page_accessed = 'gpsf_admin.php'
            AND BINARY logmessage = 'Installed custom Google feed product field $column.'
          LIMIT 1"
    );
    return !$creation->EOF;
}

function gpsf_custom_product_field_install_control($slot, $column, $key = ''): string
{
    global $sniffer;

    $slot = (int)$slot;
    if ($slot < 1 || $slot > 5) {
        return '<span class="text-danger">Invalid custom-field slot</span>';
    }

    $column = trim((string)$column);
    $name = ($key !== '') ? "configuration[$key]" : 'configuration_value';
    $inputId = 'gpsf-custom-product-field-' . $slot;
    $control = zen_draw_input_field(
        $name,
        $column,
        'id="' . $inputId . '" maxlength="64" pattern="[a-z][a-z0-9_]{0,63}" placeholder="e.g. vehicle_type"'
    );

    if ($column !== '' && preg_match('/^[a-z][a-z0-9_]{0,63}$/', $column) === 1 && stripos($column, 'xml') !== 0 && $sniffer->field_exists(TABLE_PRODUCTS, $column)) {
        $control .= ' <span class="label label-success">Installed</span>';
    }

    $parameters = http_build_query(
        [
            'action' => 'install_custom_product_field',
            'slot' => $slot,
            'gID' => (int)($_GET['gID'] ?? 0),
            'securityToken' => $_SESSION['securityToken'],
        ]
    );
    $installUrl = html_entity_decode(
        zen_href_link(FILENAME_GPSF_ADMIN, $parameters),
        ENT_QUOTES,
        CHARSET
    ) . '&column=';
    $onclick = 'window.location.href=' . json_encode($installUrl) .
        '+encodeURIComponent(document.getElementById(' . json_encode($inputId) . ').value);';

    return $control . ' <button type="button" class="btn btn-primary btn-sm" onclick="' .
        htmlspecialchars($onclick, ENT_QUOTES, CHARSET) . '">Install</button>';
}
