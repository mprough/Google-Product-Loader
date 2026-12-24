<?php
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG) {
    exit;
}
// Earlier HTTP controllers bootstrap Zen Cart. Take over before their generator runs.
$merchantFeedEntry = basename($_SERVER['SCRIPT_FILENAME'] ?? '');
if ($merchantFeedEntry === 'gpsf_main_controller.php'
    || ($merchantFeedEntry === 'index.php' && ($_GET['gpsf_run'] ?? '') === '1')) {
    $autoLoadConfig[999][] = ['autoType' => 'init_script', 'loadFile' => 'init_merchant_feed.php'];
}
unset($merchantFeedEntry);
