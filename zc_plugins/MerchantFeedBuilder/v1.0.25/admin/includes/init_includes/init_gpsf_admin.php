<?php
// -----
// An initialization script to install the Red Headed Stepchild of Zen Cart® Google Product Search Feeder II.
// Copyright 2023-2026, https://vinosdefrutastropicales.com
// Modifications Copyright 2026 PRO-Webs, Inc. (Melanie Prough), https://PRO-Webs.net
//
// Last updated: PRO-Webs Merchant Feed Builder v1.0.25
//
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

// Check the native configuration form before Zen Cart writes its settings.
// Single-edit pages and both generations of Save All use different field names.
if (!empty($_SESSION['admin_id']) && ($_GET['cmd'] ?? '') === 'configuration'
    && in_array($_GET['action'] ?? '', ['save', 'saveall'], true) && !empty($_POST)) {
    require_once dirname(__DIR__, 2) . '/slots.php';
    $gpsfBefore = [];
    $gpsfChanges = [];
    $gpsfSlots = $db->Execute(
        "SELECT configuration_key, configuration_id, configuration_value, configuration_group_id FROM " . TABLE_CONFIGURATION . "
          WHERE configuration_key IN ('GPSF_CUSTOM_PRODUCT_FIELD_1','GPSF_CUSTOM_PRODUCT_FIELD_2',
                                      'GPSF_CUSTOM_PRODUCT_FIELD_3','GPSF_CUSTOM_PRODUCT_FIELD_4','GPSF_CUSTOM_PRODUCT_FIELD_5')"
    );
    foreach ($gpsfSlots as $gpsfSlot) {
        $gpsfId = (int)$gpsfSlot['configuration_id'];
        $gpsfName = 'cfg_' . $gpsfId;
        $slotNumber = (int)substr($gpsfSlot['configuration_key'], -1);
        $gpsfBefore[$slotNumber] = trim((string)$gpsfSlot['configuration_value']);
        $gpsfValues = [];
        if ($_GET['action'] === 'save') {
            if ((int)($_GET['cID'] ?? 0) === $gpsfId) {
                $gpsfValues[] = $_POST['configuration_value'] ?? '';
            }
        } else {
            $nested = $_POST['configuration'] ?? [];
            if (is_array($nested) && array_key_exists($gpsfName, $nested)) {
                $gpsfValues[] = $nested[$gpsfName];
            } elseif (array_key_exists($gpsfName, $_POST)) {
                $gpsfValues[] = $_POST[$gpsfName];
            }
        }
        foreach ($gpsfValues as $gpsfValue) {
            $gpsfColumn = is_string($gpsfValue) ? trim($gpsfValue) : null;
            $gpsfChanges[$slotNumber] = $gpsfColumn;
            if ($gpsfColumn === '' || $gpsfColumn === $gpsfSlot['configuration_value']) {
                continue;
            }
            if ($gpsfColumn === null || !preg_match('/^[a-z][a-z0-9_]{0,63}$/D', $gpsfColumn)
                || str_starts_with($gpsfColumn, 'xml') || !gpsf_column_available($gpsfColumn)) {
                $messageStack->add_session('Choose a new custom field name. Existing product columns cannot be claimed. No changes saved.', 'error');
                zen_redirect(zen_href_link(FILENAME_CONFIGURATION, 'gID=' . (int)$gpsfSlot['configuration_group_id']));
            }
        }
    }
    $gpsfSlotError = mfb_slot_error($gpsfBefore, $gpsfChanges);
    if ($gpsfSlotError !== '') {
        $messageStack->add_session($gpsfSlotError, 'error');
        zen_redirect(zen_href_link(FILENAME_CONFIGURATION, 'gID=' . (int)$gpsfSlot['configuration_group_id']));
    }
}
