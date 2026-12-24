<?php
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG) {
    exit;
}
if (($_GET['gpsf_run'] ?? '') === '1' && basename($_SERVER['SCRIPT_NAME'] ?? '') === 'index.php') {
    $autoLoadConfig[999][] = ['autoType' => 'init_script', 'loadFile' => 'init_merchant_feed.php'];
}
