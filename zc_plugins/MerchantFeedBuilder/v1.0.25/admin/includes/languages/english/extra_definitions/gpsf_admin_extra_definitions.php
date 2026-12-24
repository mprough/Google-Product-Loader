<?php
if (!defined('IS_ADMIN_FLAG')) {
    http_response_code(403);
    exit;
}
// -----
// Red Headed Stepchild of Zen Cart® Google Product Search Feeder II, extra language definitions.
// Copyright 2023-2026, https://vinosdefrutastropicales.com
// Modifications Copyright 2026 PRO-Webs, Inc. (Melanie Prough), https://PRO-Webs.net
//
// Last updated: PRO-Webs Merchant Feed Builder v1.0.19
//
require_once dirname(__DIR__, 5) . '/translations.php';
foreach (mfb_translate('menu', [
    'BOX_GPSF' => 'PRO-Webs Merchant Feed Builder',
    'BOX_CONFIGURATION_GPSF' => 'PRO-Webs Merchant Feed Builder',
]) as $gpsfName => $gpsfText) {
    if (!defined($gpsfName)) {
        define($gpsfName, $gpsfText);
    }
}
unset($gpsfName, $gpsfText);
